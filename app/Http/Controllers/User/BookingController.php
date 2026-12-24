<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Payment;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['schedule.psikolog.user', 'payment'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.booking.index', compact('bookings'));
    }

    public function create(Schedule $schedule)
    {
        if (!$schedule->is_available || $schedule->isBooked()) {
            return back()->with('error', 'Jadwal tidak tersedia.');
        }

        $schedule->load('psikolog.user');

        return view('user.booking.create', compact('schedule'));
    }

    public function store(Request $request, NaiveBayesSentimentService $sentimentService)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'complaint' => 'required|string|min:10|max:1000',
            'notes' => 'nullable|string|max:500',
        ], [
            'complaint.required' => 'Keluhan wajib diisi.',
            'complaint.min' => 'Keluhan minimal 10 karakter.',
            'complaint.max' => 'Keluhan maksimal 1.000 karakter.',
            'notes.max' => 'Catatan tambahan maksimal 500 karakter.',
        ]);

        $schedule = Schedule::with('psikolog')->findOrFail($request->schedule_id);

        if (!$schedule->is_available || $schedule->isBooked()) {
            return back()->with('error', 'Jadwal tidak tersedia.');
        }

        $classification = $sentimentService->classifyComplaint($request->complaint);

        DB::beginTransaction();
        try {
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
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $schedule->psikolog->consultation_fee,
                'status' => 'pending',
            ]);

            // Mark schedule as unavailable
            $schedule->update(['is_available' => false]);

            DB::commit();

            return redirect()->route('user.booking.payment', $booking)
                ->with('success', 'Booking berhasil dibuat. Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function show(Booking $booking)
    {
        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $booking->load(['schedule.psikolog.user', 'payment', 'consultation']);

        $availableSchedules = Schedule::where('psikolog_id', $booking->schedule->psikolog_id)
            ->where('id', '!=', $booking->schedule_id)
            ->where('is_available', true)
            ->whereDate('date', '>=', now()->toDateString())
            ->whereDoesntHave('bookings', function ($query) {
                $query->whereIn('status', ['pending', 'confirmed', 'rescheduled']);
            })
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('user.booking.show', compact('booking', 'availableSchedules'));
    }

    public function payment(Booking $booking)
    {
        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($booking->isPaid()) {
            return redirect()->route('user.booking.show', $booking)
                ->with('info', 'Pembayaran sudah dilakukan.');
        }

        $booking->load(['schedule.psikolog.user', 'payment']);

        return view('user.booking.payment', compact('booking'));
    }

    public function processPayment(Request $request, Booking $booking)
    {
        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'payment_method' => 'required|in:transfer,ewallet,cash',
            'proof_of_payment' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $proofPath = $request->file('proof_of_payment')->store('payment-proofs', 'local');

        $booking->payment->update([
            'payment_method' => $request->payment_method,
            'proof_of_payment' => $proofPath,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('user.booking.show', $booking)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function cancel(Booking $booking, Request $request)
    {
        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if (!$booking->canBeCancelled()) {
            return back()->with('error', 'Booking tidak dapat dibatalkan.');
        }

        $request->validate([
            'cancel_reason' => 'required|string|min:10|max:500',
        ], [
            'cancel_reason.required' => 'Alasan pembatalan wajib diisi.',
            'cancel_reason.min' => 'Alasan pembatalan minimal 10 karakter.',
            'cancel_reason.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ]);

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancel_reason' => $request->cancel_reason,
        ]);

        // Make schedule available again
        $booking->schedule->update(['is_available' => true]);

        return redirect()->route('user.booking.index')
            ->with('success', 'Booking berhasil dibatalkan.');
    }

    /**
     * Mengundur jadwal booking (reschedule) secara atomik sekaligus memicu
     * re-klasifikasi sentimen keluhan melalui NaiveBayesSentimentService.
     */
    public function reschedule(Request $request, Booking $booking, NaiveBayesSentimentService $sentimentService)
    {
        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if (!$booking->canBeRescheduled()) {
            return back()->with('error', 'Booking tidak dapat dijadwalkan ulang.');
        }

        $request->validate([
            'new_schedule_id' => 'required|exists:schedules,id',
            'complaint' => 'nullable|string|min:10|max:1000',
            'reschedule_reason' => 'nullable|string|max:500',
        ]);

        $newSchedule = Schedule::findOrFail($request->new_schedule_id);

        if ((int) $newSchedule->id === (int) $booking->schedule_id || !$newSchedule->is_available || $newSchedule->isBooked()) {
            return back()->with('error', 'Jadwal baru tidak tersedia.');
        }

        if ((int) $newSchedule->psikolog_id !== (int) $booking->schedule->psikolog_id) {
            return back()->with('error', 'Jadwal baru harus dengan psikolog yang sama.');
        }

        $finalComplaint = $request->filled('complaint') ? trim($request->complaint) : $booking->complaint;
        $classification = $sentimentService->classifyComplaint($finalComplaint);

        $updatedNotes = $booking->notes;
        if ($request->filled('reschedule_reason')) {
            $reasonLine = '[Alasan Reschedule]: ' . trim($request->reschedule_reason);
            $updatedNotes = $updatedNotes ? ($updatedNotes . "\n" . $reasonLine) : $reasonLine;
        }

        DB::beginTransaction();
        try {
            // Release old schedule
            $booking->schedule->update(['is_available' => true]);

            // Update booking + re-classify sentiment
            $booking->update([
                'schedule_id' => $newSchedule->id,
                'status' => 'rescheduled',
                'complaint' => $finalComplaint,
                'sentiment_label' => $classification['sentiment_label'],
                'priority_score' => $classification['priority_score'],
                'notes' => $updatedNotes,
            ]);

            // Reserve new schedule
            $newSchedule->update(['is_available' => false]);

            DB::commit();

            return redirect()->route('user.booking.show', $booking)
                ->with(
                    'success',
                    'Jadwal booking berhasil diundur ke ' . $newSchedule->date->format('d M Y')
                    . ' (' . $newSchedule->formatted_time . ').'
                );
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan saat mengundur jadwal. Silakan coba lagi.');
        }
    }
}
