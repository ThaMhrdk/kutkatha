<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Booking;
use App\Models\ChatMessage;
use App\Notifications\ConsultationCompletedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ConsultationController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $psikolog = Auth::user()->psikolog;

        if (!$psikolog) {
            return redirect()->route('home')->with('error', 'Profil psikolog tidak ditemukan.');
        }

        $query = Consultation::with(['booking.user', 'booking.schedule'])
            ->whereHas('booking.schedule', function ($q) use ($psikolog) {
                $q->where('psikolog_id', $psikolog->id);
            });

        if ($request->filled('status')) {
            $status = $request->status === 'in_progress' ? 'ongoing' : $request->status;
            if (in_array($status, ['ongoing', 'completed'], true)) {
                $query->where('status', $status);
            }
        }

        $consultations = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('psikolog.consultation.index', compact('consultations'));
    }

    public function start(Booking $booking)
    {
        $this->authorize('manage', $booking);

        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Booking belum dikonfirmasi.');
        }

        if (!$booking->isPaid()) {
            return back()->with('error', 'Pembayaran belum dilakukan.');
        }

        $consultation = Consultation::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'status' => 'ongoing',
                'started_at' => now(),
            ]
        );

        return redirect()->route('psikolog.consultation.show', $consultation);
    }

    public function show(Consultation $consultation)
    {
        $this->authorize('manage', $consultation);

        $consultation->load(['booking.user', 'booking.schedule', 'chatMessages.sender', 'feedback']);

        return view('psikolog.consultation.show', compact('consultation'));
    }

    public function chat(Consultation $consultation)
    {
        $this->authorize('manage', $consultation);

        $consultation->load(['booking.user', 'booking.schedule', 'chatMessages.sender']);

        // Pass messages for the view
        $messages = $consultation->chatMessages;

        return view('psikolog.consultation.chat', compact('consultation', 'messages'));
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        $this->authorize('manage', $consultation);

        if ($consultation->isCompleted()) {
            return back()->with('error', 'Konsultasi telah selesai dan tidak dapat menerima pesan baru.');
        }

        $request->validate([
            'message' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat-attachments', 'local');
        }

        ChatMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => Auth::id(),
            'message' => $request->message,
            'attachment' => $attachmentPath,
        ]);

        return back()->with('success', 'Pesan terkirim!');
    }

    public function complete(Request $request, Consultation $consultation)
    {
        $this->authorize('manage', $consultation);

        if ($consultation->isCompleted()) {
            return redirect()->route('psikolog.consultation.show', $consultation)
                ->with('info', 'Konsultasi ini sudah selesai.');
        }

        $request->validate([
            'summary' => 'required|string|min:20|max:3000',
            'diagnosis' => 'nullable|string|max:1000',
            'recommendation' => 'required|string|min:20|max:3000',
            'follow_up_notes' => 'nullable|string|max:1000',
            'next_session_date' => 'nullable|date|after:today',
        ], [
            'summary.required' => 'Ringkasan konsultasi wajib diisi.',
            'summary.min' => 'Ringkasan konsultasi minimal 20 karakter.',
            'summary.max' => 'Ringkasan konsultasi maksimal 3.000 karakter.',
            'diagnosis.max' => 'Diagnosis maksimal 1.000 karakter.',
            'recommendation.required' => 'Rekomendasi wajib diisi.',
            'recommendation.min' => 'Rekomendasi minimal 20 karakter.',
            'recommendation.max' => 'Rekomendasi maksimal 3.000 karakter.',
            'follow_up_notes.max' => 'Catatan tindak lanjut maksimal 1.000 karakter.',
            'next_session_date.after' => 'Tanggal sesi berikutnya harus setelah hari ini.',
        ]);

        $consultation->update([
            'summary' => $request->summary,
            'diagnosis' => $request->diagnosis,
            'recommendation' => $request->recommendation,
            'follow_up_notes' => $request->follow_up_notes,
            'next_session_date' => $request->next_session_date,
            'status' => 'completed',
            'ended_at' => now(),
        ]);

        $consultation->booking->update(['status' => 'completed']);

        if ($consultation->booking->user) {
            try {
                $consultation->booking->user->notify(
                    new ConsultationCompletedNotification($consultation->loadMissing('booking.schedule.psikolog.user'))
                );
            } catch (\Throwable $e) {
                Log::warning('Failed to notify user of completed consultation: ' . $e->getMessage());
            }
        }

        return redirect()->route('psikolog.consultation.index')
            ->with('success', 'Konsultasi selesai. Hasil telah dikirim ke user.');
    }
}
