<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Payment;
use App\Models\Psikolog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PrivateDocumentController extends Controller
{
    private const ALLOWED_EXTENSIONS = [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp',
        'pdf',
        'doc',
        'docx',
    ];

    /**
     * Serve psychologist STR or certificate document to admin or owner only.
     */
    public function psikologDocument(Request $request, Psikolog $psikolog, string $type): BinaryFileResponse
    {
        $user = $request->user();
        if (!$user || (!$user->isAdmin() && (int) $psikolog->user_id !== (int) $user->id)) {
            abort(403);
        }

        $path = match ($type) {
            'str' => $psikolog->str_document,
            'certificate' => $psikolog->certificate_document,
            default => null,
        };

        return $this->servePrivateFile($path);
    }

    /**
     * Serve booking payment proof to admin, booking owner, or assigned psychologist only.
     */
    public function paymentProof(Request $request, Payment $payment): BinaryFileResponse
    {
        $user = $request->user();
        $payment->loadMissing('booking.schedule');
        $booking = $payment->booking;

        if (!$user || !$booking) {
            abort(404);
        }

        $isOwner = (int) $booking->user_id === (int) $user->id;
        $isPsikolog = $user->psikolog
            && $booking->schedule
            && (int) $booking->schedule->psikolog_id === (int) $user->psikolog->id;

        if (!$user->isAdmin() && !$isOwner && !$isPsikolog) {
            abort(403);
        }

        return $this->servePrivateFile($payment->proof_of_payment);
    }

    /**
     * Serve consultation chat attachment to admin, booking owner, or assigned psychologist only.
     */
    public function chatAttachment(Request $request, ChatMessage $chatMessage): BinaryFileResponse
    {
        $user = $request->user();
        $chatMessage->loadMissing('consultation.booking.schedule');
        $booking = $chatMessage->consultation?->booking;

        if (!$user || !$booking) {
            abort(404);
        }

        $isOwner = (int) $booking->user_id === (int) $user->id;
        $isPsikolog = $user->psikolog
            && $booking->schedule
            && (int) $booking->schedule->psikolog_id === (int) $user->psikolog->id;

        if (!$user->isAdmin() && !$isOwner && !$isPsikolog) {
            abort(403);
        }

        return $this->servePrivateFile($chatMessage->attachment);
    }

    /**
     * Safely resolve and serve a private file from local disk (fallback to public for legacy data).
     */
    private function servePrivateFile(?string $path): BinaryFileResponse
    {
        if ($path === null || trim($path) === '') {
            abort(404);
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if (
            $normalized === ''
            || str_contains($normalized, '..')
            || preg_match('#(^|/)\.#', $normalized)
        ) {
            abort(404);
        }

        $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            abort(404);
        }

        $diskName = null;
        if (Storage::disk('local')->exists($normalized)) {
            $diskName = 'local';
        } elseif (Storage::disk('public')->exists($normalized)) {
            $diskName = 'public';
        } else {
            abort(404);
        }

        $disk = Storage::disk($diskName);
        $realBase = realpath($disk->path(''));
        $realTarget = realpath($disk->path($normalized));
        if (
            $realBase === false
            || $realTarget === false
            || !str_starts_with($realTarget, $realBase . DIRECTORY_SEPARATOR)
            || !is_file($realTarget)
        ) {
            abort(404);
        }

        $filename = basename($realTarget);
        $headers = [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ];

        if (in_array($ext, ['doc', 'docx'], true)) {
            $headers['Content-Disposition'] = 'attachment; filename="' . $filename . '"';
        } elseif ($ext === 'pdf') {
            $headers['Content-Type'] = 'application/pdf';
            $headers['Content-Disposition'] = 'inline; filename="' . $filename . '"';
        }

        return response()->file($realTarget, $headers);
    }
}
