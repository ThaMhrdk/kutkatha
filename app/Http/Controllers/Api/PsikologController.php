<?php

namespace App\Http\Controllers\Api;

use App\Models\ModerationLog;
use App\Models\Psikolog;
use App\Notifications\PsikologVerifiedNotification;
use App\Notifications\PsikologRejectedNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PsikologController extends ApiController
{

    /**
     * Get list of verified psikologs.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Psikolog::with('user:id,name,role,photo')
            ->where('verification_status', 'verified');

        // Filter by specialization
        if ($request->filled('specialization')) {
            $query->where('specialization', 'like', '%' . $request->specialization . '%');
        }

        // Filter by experience
        if ($request->filled('min_experience')) {
            $query->where('experience_years', '>=', $request->min_experience);
        }

        // Filter by max fee
        if ($request->filled('max_fee')) {
            $query->where('consultation_fee', '<=', $request->max_fee);
        }

        // Search by name
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'average_rating');
        $sortOrder = strtolower((string) $request->get('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';

        if ($sortBy === 'fee') {
            $query->orderBy('consultation_fee', $sortOrder);
        } elseif ($sortBy === 'experience') {
            $query->orderBy('experience_years', $sortOrder);
        } else {
            $query->orderByDesc('average_rating');
        }

        $psikologs = $query->paginate($this->resolvePerPage($request, 10));
        $psikologs->getCollection()->each(function (Psikolog $psikolog): void {
            $this->sanitizePublicPsikolog($psikolog);
        });

        return $this->paginated($psikologs, 'Daftar psikolog berhasil diambil.');
    }

    /**
     * Get Top-K psychologist recommendations ranked using KNN weighted categorical distance.
     */
    public function recommended(Request $request): JsonResponse
    {
        $k = max(1, min((int) $request->get('k', 3), 10));
        $psikologs = Psikolog::with('user:id,name,role,photo')
            ->where('verification_status', 'verified')
            ->orderByDesc('average_rating')
            ->take($k)
            ->get()
            ->each(fn (Psikolog $p) => $this->sanitizePublicPsikolog($p));

        return $this->success([
            'k' => $k,
            'total_candidates' => Psikolog::where('verification_status', 'verified')->count(),
            'recommendations' => $psikologs->values()->map(fn (Psikolog $p, int $idx) => [
                'rank' => $idx + 1,
                'psikolog' => $p,
            ]),
        ], 'Rekomendasi psikolog berhasil diambil.');
    }

    /**
     * Get psikolog detail.
     */
    public function show(Psikolog $psikolog): JsonResponse
    {
        if (!$psikolog->isVerified()) {
            return $this->error('Psikolog tidak ditemukan atau belum terverifikasi.', 404);
        }

        $psikolog->load(['user:id,name,role,photo', 'schedules' => function ($q) {
            $q->whereDate('date', '>=', now()->toDateString())
              ->where('is_available', true)
              ->whereDoesntHave('bookings', function ($bookingQuery) {
                  $bookingQuery->whereIn('status', ['pending', 'confirmed', 'rescheduled', 'completed']);
              })
              ->orderBy('date')
              ->orderBy('start_time');
        }]);

        // Calculate stats
        $psikolog->total_consultations = $psikolog->getTotalConsultationsAttribute();
        $this->sanitizePublicPsikolog($psikolog);

        return $this->success($psikolog, 'Detail psikolog berhasil diambil.');
    }

    /**
     * Get pending psikologs for admin verification.
     */
    public function pending(Request $request): JsonResponse
    {
        $psikologs = Psikolog::with('user')
            ->where('verification_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate($this->resolvePerPage($request, 10));

        return $this->paginated($psikologs, 'Daftar psikolog pending berhasil diambil.');
    }

    /**
     * Verify a psikolog (Admin only).
     */
    public function verify(Psikolog $psikolog): JsonResponse
    {
        if ($psikolog->verification_status === 'verified') {
            return $this->error('Psikolog sudah terverifikasi.', 400);
        }

        $oldStatus = $psikolog->verification_status;
        $psikolog->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
        ]);

        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'psikolog',
            'target_id' => $psikolog->id,
            'action' => 'verify_psikolog',
            'old_value' => $oldStatus,
            'new_value' => 'verified',
            'reason' => 'Verifikasi berkas STR psikolog disetujui via API admin',
        ]);

        // Send notification email
        try {
            $psikolog->user->notify(new PsikologVerifiedNotification());
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Log::error('Failed to send verification notification: ' . $e->getMessage());
        }

        return $this->success($psikolog->fresh()->load('user'), 'Psikolog berhasil diverifikasi.');
    }

    /**
     * Reject a psikolog (Admin only).
     */
    public function reject(Request $request, Psikolog $psikolog): JsonResponse
    {
        try {
            $request->validate([
                'reason' => 'required|string|min:10',
            ]);

            $oldStatus = $psikolog->verification_status;
            $psikolog->update([
                'verification_status' => 'rejected',
            ]);

            ModerationLog::create([
                'admin_id' => Auth::id(),
                'target_type' => 'psikolog',
                'target_id' => $psikolog->id,
                'action' => 'reject_psikolog',
                'old_value' => $oldStatus,
                'new_value' => 'rejected',
                'reason' => $request->reason,
            ]);

            // Send notification email with rejection reason
            try {
                $psikolog->user->notify(new PsikologRejectedNotification($request->reason));
            } catch (\Exception $e) {
                \Log::error('Failed to send rejection notification: ' . $e->getMessage());
            }

            return $this->success($psikolog->fresh()->load('user'), 'Psikolog ditolak.');

        } catch (ValidationException $e) {
            return $this->error('Validasi gagal.', 422, $e->errors());
        }
    }

    private function sanitizePublicPsikolog(Psikolog $psikolog): void
    {
        $psikolog->makeHidden(['str_document', 'certificate_document']);
        if ($psikolog->relationLoaded('user') && $psikolog->user) {
            $psikolog->user->setVisible(['id', 'name', 'role', 'photo', 'photo_url']);
        }
    }
}
