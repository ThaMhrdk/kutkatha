<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModerationLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $totalUsers = User::count();
        $activeUsersCount = User::where('is_active', true)->count();
        $inactiveUsersCount = User::where('is_active', false)->count();
        $psikologCount = User::where('role', 'psikolog')->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'activeUsersCount',
            'inactiveUsersCount',
            'psikologCount'
        ));
    }

    public function toggleActive(User $user)
    {
        if ((int) $user->id === (int) Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $oldState = ($user->is_active ?? true) ? 'active' : 'inactive';
        $nextState = !($user->is_active ?? true);
        $user->update(['is_active' => $nextState]);

        if (!$nextState) {
            $user->tokens()->delete();
            if (Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }
        }

        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'user',
            'target_id' => $user->id,
            'action' => $nextState ? 'activate_user' : 'deactivate_user',
            'old_value' => $oldState,
            'new_value' => $nextState ? 'active' : 'inactive',
            'reason' => "Status akun {$user->email} diubah oleh admin",
        ]);

        $label = $nextState ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$label}.");
    }
}
