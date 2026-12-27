<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModerationLog;
use App\Models\Psikolog;
use App\Notifications\PsikologRejectedNotification;
use App\Notifications\PsikologVerifiedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PsikologVerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Psikolog::with('user');

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('str_number', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $psikologs = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $pendingCount = Psikolog::where('verification_status', 'pending')->count();
        $verifiedCount = Psikolog::where('verification_status', 'verified')->count();
        $rejectedCount = Psikolog::where('verification_status', 'rejected')->count();

        return view('admin.verification.index', compact('psikologs', 'pendingCount', 'verifiedCount', 'rejectedCount'));
    }

    public function show(Psikolog $psikolog)
    {
        $psikolog->load('user');

        return view('admin.verification.show', compact('psikolog'));
    }

    public function verify(Psikolog $psikolog)
    {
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
            'reason' => 'Verifikasi berkas STR psikolog disetujui oleh admin',
        ]);

        if ($psikolog->user) {
            try {
                $psikolog->user->notify(new PsikologVerifiedNotification());
            } catch (\Throwable $e) {
                Log::warning('Failed to notify verified psikolog: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Psikolog berhasil diverifikasi.');
    }

    public function reject(Request $request, Psikolog $psikolog)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10',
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
            'reason' => $request->rejection_reason,
        ]);

        if ($psikolog->user) {
            try {
                $psikolog->user->notify(new PsikologRejectedNotification($request->rejection_reason));
            } catch (\Throwable $e) {
                Log::warning('Failed to notify rejected psikolog: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Psikolog ditolak.');
    }
}
