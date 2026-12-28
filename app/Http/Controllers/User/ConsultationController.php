<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Feedback;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = Consultation::with(['booking.schedule.psikolog.user'])
            ->whereHas('booking', function ($q) {
                $q->where('user_id', Auth::id());
            });

        if ($request->filled('status')) {
            $status = $request->status === 'in_progress' ? 'ongoing' : $request->status;
            if (in_array($status, ['ongoing', 'completed'], true)) {
                $query->where('status', $status);
            }
        }

        $consultations = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('user.consultation.index', compact('consultations'));
    }

    public function show(Consultation $consultation)
    {
        $this->authorize('manage', $consultation);

        $consultation->load(['booking.schedule.psikolog.user', 'feedback', 'chatMessages.sender']);

        return view('user.consultation.show', compact('consultation'));
    }

    public function chat(Consultation $consultation)
    {
        $this->authorize('manage', $consultation);

        $consultation->load(['booking.schedule.psikolog.user', 'chatMessages.sender']);

        // Pass messages for the view
        $messages = $consultation->chatMessages;

        return view('user.consultation.chat', compact('consultation', 'messages'));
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

    public function feedback(Consultation $consultation)
    {
        $this->authorize('manage', $consultation);

        if (!$consultation->isCompleted()) {
            return redirect()->route('user.consultation.show', $consultation)
                ->with('error', 'Feedback hanya dapat diberikan setelah konsultasi selesai.');
        }

        if ($consultation->feedback) {
            return redirect()->route('user.consultation.show', $consultation)
                ->with('info', 'Anda sudah memberikan feedback.');
        }

        $consultation->load('booking.schedule.psikolog.user');

        return view('user.consultation.feedback', compact('consultation'));
    }

    public function storeFeedback(Request $request, Consultation $consultation)
    {
        $this->authorize('manage', $consultation);

        if (!$consultation->isCompleted()) {
            return redirect()->route('user.consultation.show', $consultation)
                ->with('error', 'Feedback hanya dapat diberikan setelah konsultasi selesai.');
        }

        if ($consultation->feedback) {
            return back()->with('error', 'Feedback sudah diberikan.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'is_anonymous' => 'boolean',
        ]);

        Feedback::create([
            'consultation_id' => $consultation->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_anonymous' => $request->boolean('is_anonymous'),
        ]);

        return redirect()->route('user.consultation.show', $consultation)
            ->with('success', 'Terima kasih atas feedback Anda!');
    }
}
