<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Booking;
use App\Models\Consultation;
use App\Models\ForumTopic;
use App\Models\ModerationLog;
use App\Models\Psikolog;
use App\Models\SensorLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalPemerintah = User::where('role', 'pemerintah')->count();
        $totalPsikologs = Psikolog::count();
        $verifiedPsikologs = Psikolog::where('verification_status', 'verified')->count();
        $pendingVerifications = Psikolog::where('verification_status', 'pending')->count();
        $totalConsultations = Consultation::where('status', 'completed')->count();
        $totalBookings = Booking::count();
        $totalArticles = Article::count();

        $recentBookings = Booking::with(['user', 'schedule.psikolog.user'])
            ->latest()
            ->take(10)
            ->get();

        $pendingPsikologs = Psikolog::with('user')
            ->where('verification_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $monthlyConsultations = Consultation::whereYear('created_at', now()->year)
            ->get(['created_at'])
            ->groupBy(fn ($c) => (int) $c->created_at->format('n'))
            ->map->count()
            ->toArray();

        $topicDistribution = ForumTopic::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        $latestSensorLog = SensorLog::orderByDesc('recorded_at')->first();
        $sensorAlertCount = SensorLog::whereIn('status', ['warning', 'alert'])->count();
        $recentModerationLogs = ModerationLog::with('admin')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalPemerintah',
            'totalPsikologs',
            'verifiedPsikologs',
            'pendingVerifications',
            'totalConsultations',
            'totalBookings',
            'totalArticles',
            'recentBookings',
            'pendingPsikologs',
            'monthlyConsultations',
            'topicDistribution',
            'latestSensorLog',
            'sensorAlertCount',
            'recentModerationLogs'
        ));
    }
}
