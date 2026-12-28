<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Notifications\BookingConfirmedNotification;
use App\Notifications\BookingRejectedNotification;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $psikolog = Auth::user()->psikolog;

        if (!$psikolog) {
            return redirect()->route('home')->with('error', 'Profil psikolog tidak ditemukan.');
        }

        $query = Booking::with(['user', 'schedule', 'payment'])
            ->whereHas('schedule', function($q) use ($psikolog) {
                $q->where('psikolog_id', $psikolog->id);
            });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sentiment')) {
            $query->where('sentiment_label', $request->sentiment);
        }

        $bookings = $query->orderByRaw(NaiveBayesSentimentService::sentimentOrderSql('sentiment_label'))
            ->orderByRaw('COALESCE(priority_score, 0) DESC')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $sentimentClasses = NaiveBayesSentimentService::classes();

        return view('psikolog.booking.index', compact('bookings', 'sentimentClasses'));
    }

    public function show(Booking $booking)
    {
        $psikolog = Auth::user()->psikolog;
        if (!$psikolog) {
            return redirect()->route('home')->with('error', 'Profil psikolog tidak ditemukan.');
        }
        // Use == instead of !== for type-safe comparison (int vs string from DB)
        if ((int)$booking->schedule->psikolog_id != (int)$psikolog->id) {
            abort(403, 'Unauthorized');
        }

        $booking->load(['user', 'schedule', 'payment', 'consultation']);

        return view('psikolog.booking.show', compact('booking'));
    }

    public function confirm(Booking $booking)
    {
        $psikolog = Auth::user()->psikolog;
        if (!$psikolog) {
            return redirect()->route('home')->with('error', 'Profil psikolog tidak ditemukan.');
        }
        // Use == instead of !== for type-safe comparison (int vs string from DB)
        if ((int)$booking->schedule->psikolog_id != (int)$psikolog->id) {
            abort(403, 'Unauthorized');
        }

        if (!in_array($booking->status, ['pending', 'rescheduled'])) {
            return back()->with('error', 'Booking tidak dapat dikonfirmasi.');
        }

        if (!$booking->isPaid()) {
            return back()->with('error', 'Pembayaran belum dilakukan.');
        }

        $booking->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        // Create consultation automatically
        $consultation = \App\Models\Consultation::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'status' => 'ongoing',
                'started_at' => now(),
            ]
        );

        if ($booking->user) {
            try {
                $booking->user->notify(new BookingConfirmedNotification($booking->loadMissing('schedule.psikolog.user')));
            } catch (\Throwable $e) {
                Log::warning('Failed to notify user of confirmed booking: ' . $e->getMessage());
            }
        }

        // Redirect based on consultation type
        $scheduleType = $booking->schedule->type;

        if ($scheduleType === 'offline') {
            // For offline/face-to-face, go to consultation detail
            return redirect()->route('psikolog.consultation.show', $consultation)
                ->with('success', 'Booking dikonfirmasi. Silakan lakukan konsultasi tatap muka.');
        } elseif ($scheduleType === 'chat') {
            // For chat, go directly to chat
            return redirect()->route('psikolog.consultation.chat', $consultation)
                ->with('success', 'Booking dikonfirmasi. Silakan mulai konsultasi chat.');
        } else {
            // For online (video call), go to chat to send meeting link
            return redirect()->route('psikolog.consultation.chat', $consultation)
                ->with('success', 'Booking dikonfirmasi. Silakan kirim link Google Meet/Zoom ke pasien.');
        }
    }

    public function reject(Request $request, Booking $booking)
    {
        $psikolog = Auth::user()->psikolog;
        if (!$psikolog) {
            return redirect()->route('home')->with('error', 'Profil psikolog tidak ditemukan.');
        }
        // Use == instead of !== for type-safe comparison (int vs string from DB)
        if ((int)$booking->schedule->psikolog_id != (int)$psikolog->id) {
            abort(403, 'Unauthorized');
        }

        if (!in_array($booking->status, ['pending', 'rescheduled'])) {
            return back()->with('error', 'Booking tidak dapat ditolak.');
        }

        $request->validate([
            'cancel_reason' => 'required|string|min:10|max:500',
        ], [
            'cancel_reason.required' => 'Alasan penolakan wajib diisi.',
            'cancel_reason.min' => 'Alasan penolakan minimal 10 karakter.',
            'cancel_reason.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        DB::transaction(function () use ($booking, $request): void {
            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancel_reason' => $request->cancel_reason,
            ]);

            if ($booking->payment) {
                $booking->payment->update([
                    'status' => $booking->payment->status === 'paid' ? 'refunded' : 'failed',
                ]);
            }

            // Make schedule available again
            $booking->schedule->update(['is_available' => true]);
        });

        if ($booking->user) {
            try {
                $booking->user->notify(new BookingRejectedNotification($booking, $request->cancel_reason));
            } catch (\Throwable $e) {
                Log::warning('Failed to notify user of rejected booking: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Booking berhasil ditolak.');
    }
}
