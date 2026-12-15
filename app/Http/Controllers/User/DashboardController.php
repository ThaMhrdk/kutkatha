<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Consultation;
use App\Models\Article;
use App\Models\ForumTopic;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(NaiveBayesSentimentService $sentimentService)
    {
        $user = Auth::user();

        $upcomingBookings = Booking::with(['schedule.psikolog.user'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'rescheduled'])
            ->whereHas('schedule', function($q) {
                $q->where('date', '>=', now()->toDateString());
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $completedConsultations = Consultation::whereHas('booking', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'completed')->count();

        $latestArticles = Article::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $recommendation = $sentimentService->recommendArticlesForUser($user, 3);

        $recentTopics = ForumTopic::with('user')
            ->withCount('posts')
            ->orderByDesc('is_pinned')
            ->latest()
            ->take(4)
            ->get();

        return view('user.dashboard', compact('upcomingBookings', 'completedConsultations', 'latestArticles', 'recommendation', 'recentTopics'));
    }
}
