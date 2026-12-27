<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StorageAssetController extends Controller
{
    /**
     * Serve public storage assets as a route-cacheable fallback when the
     * `public/storage` symlink is absent or blocked by host webserver config.
     */
    public function __invoke(string $path): BinaryFileResponse
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if (
            $normalized === ''
            || str_contains($normalized, '..')
            || preg_match('#(^|/)\.#', $normalized)
            || preg_match('#^(certificates|payments|payment-proofs|chat-attachments)/#i', $normalized)
        ) {
            abort(404);
        }

        $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'pdf'], true)) {
            abort(404);
        }

        $disk = Storage::disk('public');
        if (!$disk->exists($normalized)) {
            abort(404);
        }

        $fullPath = $disk->path($normalized);
        $realBase = realpath($disk->path(''));
        $realTarget = realpath($fullPath);
        if (
            $realBase === false
            || $realTarget === false
            || !str_starts_with($realTarget, $realBase . DIRECTORY_SEPARATOR)
            || !is_file($realTarget)
        ) {
            abort(404);
        }

        $headers = [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ];

        if ($ext === 'svg') {
            $headers['Content-Type'] = 'image/svg+xml';
            $headers['Content-Security-Policy'] = "default-src 'none'; style-src 'unsafe-inline'; sandbox";
        } elseif ($ext === 'pdf') {
            $headers['Content-Type'] = 'application/pdf';
            $headers['Content-Disposition'] = 'inline; filename="' . basename($realTarget) . '"';
        }

        return response()->file($realTarget, $headers);
    }
}
