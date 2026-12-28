<?php

namespace App\Http\Controllers\Api;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Payment;
use App\Notifications\BookingConfirmedNotification;
use App\Notifications\BookingRejectedNotification;
use App\Notifications\NewBookingNotification;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends ApiController
{
    /**
     * Get user's bookings.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Booking::with(['schedule.psikolog.user:id,name,role,photo', 'payment'])
            ->where('user_id', Auth::id());

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('date', '>=', $request->from_date);
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')
            ->paginate($this->resolvePerPage($request, 10));

        return $this->paginated($bookings, 'Daftar booking berhasil diambil.');
    }

    /**
     * Create a new booking.
     */
    public function store(Request $request, NaiveBayesSentimentService $sentimentService): JsonResponse
    {
        try {
            $request->validate([
                'schedule_id' => 'required|exists:schedules,id',
                'complaint' => 'required|string|min:10|max:1000',
                'notes' => 'nullable|string|max:500',
            ]);

            $classification = $sentimentService->classifyComplaint($request->complaint);

            DB::beginTransaction();

            try {
                $schedule = Schedule::with('psikolog.user')
                    ->whereKey($request->schedule_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Check if schedule is in the past
                if ($schedule->date && $schedule->date->lt(now()->startOfDay())) {
                    DB::rollBack();
                    return $this->error('Jadwal yang sudah lewat tidak dapat dipilih.', 400);
                }

                // Check if schedule is available
                if (!$schedule->is_available) {
                    DB::rollBack();
                    return $this->error('Jadwal tidak tersedia.', 400);
                }

                // Check if already booked
                if ($schedule->isBooked()) {
                    DB::rollBack();
                    return $this->error('Jadwal sudah di-booking.', 400);
                }

                // Check if psikolog is verified
                if (!$schedule->psikolog || !$schedule->psikolog->isVerified()) {
                    DB::rollBack();
                    return $this->error('Psikolog belum terverifikasi.', 400);
                }

                // Create booking
                $booking = Booking::create([
                    'user_id' => Auth::id(),
                    'schedule_id' => $schedule->id,
                    'complaint' => $request->complaint,
                    'sentiment_label' => $classification['sentiment_label'],
                    'priority_score' => $classification['priority_score'],
                    'notes' => $request->notes,
                    'status' => 'pending',
                ]);

                // Create payment record
                $payment = Payment::create([
                    'booking_id' => $booking->id,
                    'amount' => $schedule->psikolog->consultation_fee,
                    'payment_method' => 'transfer',
                    'status' => 'pending',
                ]);

                // Update schedule availability
                $schedule->update(['is_available' => false]);

                DB::commit();

                // Send notification to psikolog
                try {
                    $schedule->psikolog->user->notify(new NewBookingNotification($booking));
                } catch (\Exception $e) {
                    \Log::error('Failed to send booking notification: ' . $e->getMessage());
                }

                $booking->load(['schedule.psikolog.user:id,name,role,photo', 'payment']);

                return $this->success($booking, 'Booking berhasil dibuat.', 201);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    /**
     * Get booking detail.
     */
    public function show(Booking $booking): JsonResponse
    {
        // Check ownership
        if ((int) $booking->user_id !== (int) Auth::id()) {
            return $this->error('Unauthorized.', 403);
        }

        $booking->load(['schedule.psikolog.user:id,name,role,photo', 'payment', 'consultation']);

        return $this->success($booking, 'Detail booking berhasil diambil.');
    }

    /**
     * Cancel a booking.
     */
    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        try {
            if ((int) $booking->user_id !== (int) Auth::id()) {
                return $this->error('Unauthorized.', 403);
            }

            if (!$booking->canBeCancelled()) {
                return $this->error('Booking tidak dapat dibatalkan.', 400);
            }

            $reasonInput = $request->input('reason') ?? $request->input('cancel_reason');
            $request->merge(['reason' => $reasonInput]);
            $request->validate([
                'reason' => 'required|string|min:10|max:500',
            ]);

            DB::beginTransaction();

            try {
                $booking->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'cancel_reason' => $reasonInput,
                ]);

                // Make schedule available again
                $booking->schedule->update(['is_available' => true]);

                // Update payment if exists
                if ($booking->payment && $booking->payment->status === 'paid') {
                    $booking->payment->update(['status' => 'refunded']);
                } else if ($booking->payment) {
                    $booking->payment->update(['status' => 'failed']);
                }

                DB::commit();

                return $this->success($booking->fresh()->load('schedule.psikolog.user:id,name,role,photo'), 'Booking berhasil dibatalkan.');

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    /**
     * Reschedule a booking.
     */
    public function reschedule(Request $request, Booking $booking, NaiveBayesSentimentService $sentimentService): JsonResponse
    {
        try {
            if ((int) $booking->user_id !== (int) Auth::id()) {
                return $this->error('Unauthorized.', 403);
            }

            if (!in_array($booking->status, ['pending', 'confirmed', 'rescheduled'])) {
                return $this->error('Booking tidak dapat dijadwalkan ulang.', 400);
            }

            $request->validate([
                'new_schedule_id' => 'required|exists:schedules,id',
                'complaint' => 'nullable|string|min:10|max:1000',
            ]);

            $finalComplaint = $request->filled('complaint') ? trim($request->complaint) : $booking->complaint;
            $classification = $sentimentService->classifyComplaint($finalComplaint);

            DB::beginTransaction();

            try {
                $lockedBooking = Booking::with('schedule')
                    ->whereKey($booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!in_array($lockedBooking->status, ['pending', 'confirmed', 'rescheduled'])) {
                    DB::rollBack();
                    return $this->error('Booking tidak dapat dijadwalkan ulang.', 400);
                }

                $newSchedule = Schedule::whereKey($request->new_schedule_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($newSchedule->date && $newSchedule->date->lt(now()->startOfDay())) {
                    DB::rollBack();
                    return $this->error('Jadwal yang sudah lewat tidak dapat dipilih.', 400);
                }

                // Validate new schedule
                if ((int) $newSchedule->id === (int) $lockedBooking->schedule_id || !$newSchedule->is_available || $newSchedule->isBooked()) {
                    DB::rollBack();
                    return $this->error('Jadwal baru tidak tersedia.', 400);
                }

                // Must be same psikolog
                if ((int) $newSchedule->psikolog_id !== (int) $lockedBooking->schedule->psikolog_id) {
                    DB::rollBack();
                    return $this->error('Jadwal baru harus dengan psikolog yang sama.', 400);
                }

                // Release old schedule
                $lockedBooking->schedule->update(['is_available' => true]);

                // Update booking + re-classify sentiment
                $lockedBooking->update([
                    'schedule_id' => $newSchedule->id,
                    'status' => 'rescheduled',
                    'complaint' => $finalComplaint,
                    'sentiment_label' => $classification['sentiment_label'],
                    'priority_score' => $classification['priority_score'],
                ]);

                // Reserve new schedule
                $newSchedule->update(['is_available' => false]);

                DB::commit();

                return $this->success(
                    $lockedBooking->fresh()->load('schedule.psikolog.user:id,name,role,photo'),
                    'Jadwal berhasil diubah.'
                );

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    /**
     * Process payment for booking.
     */
    public function processPayment(Request $request, Booking $booking): JsonResponse
    {
        try {
            if ((int) $booking->user_id !== (int) Auth::id()) {
                return $this->error('Unauthorized.', 403);
            }

            if (in_array($booking->status, ['cancelled', 'completed'])) {
                return $this->error('Booking yang sudah dibatalkan atau selesai tidak dapat dibayar.', 400);
            }

            if (!$booking->payment || $booking->payment->status !== 'pending') {
                return $this->error('Tidak ada pembayaran yang pending.', 400);
            }

            $request->validate([
                'payment_method' => 'required|in:transfer,ewallet',
                'proof_of_payment' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            $proofPath = $request->file('proof_of_payment')->store('payment-proofs', 'local');

            $status = DB::transaction(function () use ($booking, $request, $proofPath): string {
                $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
                if (in_array($lockedBooking->status, ['cancelled', 'completed'])) {
                    return 'invalid_status';
                }

                $payment = Payment::where('booking_id', $lockedBooking->id)->lockForUpdate()->first();
                if (!$payment || $payment->status !== 'pending') {
                    return 'no_pending';
                }

                $payment->update([
                    'payment_method' => $request->payment_method,
                    'proof_of_payment' => $proofPath,
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                return 'paid';
            });

            if ($status === 'invalid_status') {
                return $this->error('Booking yang sudah dibatalkan atau selesai tidak dapat dibayar.', 400);
            }

            if ($status === 'no_pending') {
                return $this->error('Tidak ada pembayaran yang pending.', 400);
            }

            return $this->success(
                $booking->fresh()->load(['schedule.psikolog.user:id,name,role,photo', 'payment', 'consultation']),
                'Pembayaran berhasil diproses.'
            );

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    /**
     * Get psikolog's bookings (for psikolog role).
     */
    public function psikologBookings(Request $request): JsonResponse
    {
        $psikolog = Auth::user()->psikolog;

        if (!$psikolog) {
            return $this->error('Profil psikolog tidak ditemukan.', 404);
        }

        $query = Booking::with(['user:id,name,role,photo', 'schedule', 'payment'])
            ->whereHas('schedule', function ($q) use ($psikolog) {
                $q->where('psikolog_id', $psikolog->id);
            });

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Naive Bayes sentiment label
        if ($request->filled('sentiment')) {
            $query->where('sentiment_label', $request->sentiment);
        }

        $bookings = $query->orderByRaw(NaiveBayesSentimentService::sentimentOrderSql('sentiment_label'))
            ->orderByRaw('COALESCE(priority_score, 0) DESC')
            ->orderBy('created_at', 'desc')
            ->paginate($this->resolvePerPage($request, 10));

        return $this->paginated($bookings, 'Daftar booking berhasil diambil.');
    }

    /**
     * Confirm a booking (psikolog only).
     */
    public function confirm(Booking $booking): JsonResponse
    {
        $psikolog = Auth::user()->psikolog;

        if (!$psikolog) {
            return $this->error('Profil psikolog tidak ditemukan.', 404);
        }

        if ((int) $booking->schedule->psikolog_id !== (int) $psikolog->id) {
            return $this->error('Unauthorized.', 403);
        }

        if (!in_array($booking->status, ['pending', 'rescheduled'])) {
            return $this->error('Booking tidak dalam status pending.', 400);
        }

        // Check if payment is done
        if (!$booking->isPaid()) {
            return $this->error('Pembayaran belum dilakukan.', 400);
        }

        $booking->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        \App\Models\Consultation::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'status' => 'ongoing',
                'started_at' => now(),
            ]
        );

        // Send notification to user
        try {
            $booking->user->notify(new BookingConfirmedNotification($booking));
        } catch (\Exception $e) {
            \Log::error('Failed to send confirmation notification: ' . $e->getMessage());
        }

        return $this->success($booking->fresh()->load(['user:id,name,role,photo', 'schedule', 'payment', 'consultation']), 'Booking berhasil dikonfirmasi.');
    }

    /**
     * Reject a booking (psikolog only).
     */
    public function reject(Request $request, Booking $booking): JsonResponse
    {
        try {
            $psikolog = Auth::user()->psikolog;

            if (!$psikolog) {
                return $this->error('Profil psikolog tidak ditemukan.', 404);
            }

            if ((int) $booking->schedule->psikolog_id !== (int) $psikolog->id) {
                return $this->error('Unauthorized.', 403);
            }

            if (!in_array($booking->status, ['pending', 'rescheduled'])) {
                return $this->error('Booking tidak dalam status pending.', 400);
            }

            $reasonInput = $request->input('reason') ?? $request->input('cancel_reason');
            $request->merge(['reason' => $reasonInput]);
            $request->validate([
                'reason' => 'required|string|min:10|max:500',
            ]);

            DB::beginTransaction();

            try {
                $booking->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'cancel_reason' => $reasonInput,
                ]);

                // Make schedule available again
                $booking->schedule->update(['is_available' => true]);

                // Refund if paid, otherwise mark pending payment as failed
                if ($booking->payment) {
                    $booking->payment->update([
                        'status' => $booking->payment->status === 'paid' ? 'refunded' : 'failed',
                    ]);
                }

                DB::commit();

                // Send notification to user
                try {
                    $booking->user->notify(new BookingRejectedNotification($booking, $request->reason));
                } catch (\Exception $e) {
                    \Log::error('Failed to send rejection notification: ' . $e->getMessage());
                }

                return $this->success($booking->fresh()->load('user:id,name,role,photo'), 'Booking ditolak.');

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }
}
