<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use App\Models\Psikolog;
use App\Models\Consultation;
use App\Models\Booking;
use App\Models\Feedback;
use App\Notifications\ReportSentNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistics for cards
        $totalConsultations = Consultation::where('status', 'completed')->count();
        // Revenue calculation - sum from payments that are paid
        $totalRevenue = \App\Models\Payment::where('status', 'paid')->sum('amount');
        $totalUsers = User::where('role', 'user')->count();
        $totalPsikologs = Psikolog::where('verification_status', 'verified')->count();

        // Additional stats
        $averageRating = round(Feedback::avg('rating') ?? 0, 1);
        $activeUsers = User::where('role', 'user')
            ->where('updated_at', '>=', now()->subDays(30))
            ->count();

        // Monthly completed consultations chart (last 6 months)
        $chartLabels = [];
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $chartLabels[] = $monthDate->translatedFormat('M Y');
            $chartData[] = Consultation::where('status', 'completed')
                ->whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->count();
        }

        // Top 5 verified psychologists by completed consultations
        $topPsikologs = Psikolog::with('user')
            ->where('verification_status', 'verified')
            ->get()
            ->map(function (Psikolog $psikolog): Psikolog {
                $psikolog->consultations_count = Booking::join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
                    ->where('schedules.psikolog_id', $psikolog->id)
                    ->where('bookings.status', 'completed')
                    ->count();

                return $psikolog;
            })
            ->sortByDesc('consultations_count')
            ->take(5)
            ->values();

        return view('admin.report.index', compact(
            'reports',
            'totalConsultations',
            'totalRevenue',
            'totalUsers',
            'totalPsikologs',
            'averageRating',
            'activeUsers',
            'chartLabels',
            'chartData',
            'topPsikologs'
        ));
    }

    public function create()
    {
        return view('admin.report.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'report_type' => 'required|in:monthly,quarterly,annual',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'summary' => 'nullable|string',
        ]);

        $startAt = Carbon::parse($request->period_start)->startOfDay();
        $endAt = Carbon::parse($request->period_end)->endOfDay();

        $totalConsultations = Consultation::whereBetween('created_at', [$startAt, $endAt])
            ->where('status', 'completed')
            ->count();

        $totalUsers = User::where('role', 'user')
            ->whereBetween('created_at', [$startAt, $endAt])
            ->count();

        $totalPsikologs = Psikolog::whereBetween('created_at', [$startAt, $endAt])
            ->count();

        $statistics = [
            'consultations_by_type' => Booking::selectRaw('consultation_type, COUNT(*) as count')
                ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
                ->whereBetween('bookings.created_at', [$startAt, $endAt])
                ->groupBy('consultation_type')
                ->pluck('count', 'consultation_type')
                ->toArray(),
            'average_rating' => Consultation::with('feedback')
                ->whereBetween('consultations.created_at', [$startAt, $endAt])
                ->get()
                ->pluck('feedback.rating')
                ->filter()
                ->avg() ?? 0,
        ];

        Report::create([
            'created_by' => Auth::id(),
            'title' => $request->title,
            'report_type' => $request->report_type,
            'period_start' => $request->period_start,
            'period_end' => $request->period_end,
            'total_consultations' => $totalConsultations,
            'total_users' => $totalUsers,
            'total_psikologs' => $totalPsikologs,
            'statistics' => $statistics,
            'summary' => $request->summary,
        ]);

        return redirect()->route('admin.report.index')
            ->with('success', 'Laporan berhasil dibuat.');
    }

    public function show(Report $report)
    {
        return view('admin.report.show', compact('report'));
    }

    public function send(Report $report)
    {
        $report->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        $governmentUsers = User::where('role', 'pemerintah')->get();
        foreach ($governmentUsers as $user) {
            try {
                $user->notify(new ReportSentNotification($report));
            } catch (\Throwable $e) {
                Log::warning('Failed to notify pemerintah of sent report: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Laporan berhasil dikirim ke Pemerintah.');
    }
}
