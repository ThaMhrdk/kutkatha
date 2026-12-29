<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Psikolog;
use App\Models\Schedule;
use App\Services\RecommendationService;
use Illuminate\Http\Request;

class PsikologController extends Controller
{
    public function __construct(
        private readonly RecommendationService $recommendationService
    ) {
    }

    public function index(Request $request)
    {
        $query = Psikolog::with('user')
            ->where('verification_status', 'verified');

        // Filter by specialization
        if ($request->filled('specialization')) {
            $query->where('specialization', 'like', '%' . $request->specialization . '%');
        }

        // Filter by consultation type
        if ($request->filled('consultation_type')) {
            $query->whereHas('schedules', function ($q) use ($request) {
                $q->where('consultation_type', $request->consultation_type)
                    ->where('is_available', true)
                    ->whereDate('date', '>=', now()->toDateString())
                    ->whereDoesntHave('bookings', function ($bookingQuery) {
                        $bookingQuery->whereIn('status', ['pending', 'confirmed', 'rescheduled', 'completed']);
                    });
            });
        }

        // Search by name
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $psikologs = $query->paginate(12)->withQueryString();

        $specializations = Psikolog::where('verification_status', 'verified')
            ->whereNotNull('specialization')
            ->distinct()
            ->pluck('specialization');

        $isRecommendationActive = $request->boolean('recommend')
            || $request->filled('pref_specialization')
            || $request->filled('pref_consultation_type');

        $rawType = $request->input('pref_consultation_type');
        $validatedType = in_array($rawType, RecommendationService::ALLOWED_CONSULTATION_TYPES, true)
            ? $rawType
            : null;
        $requestedK = max(1, min(5, (int) $request->input('k', RecommendationService::DEFAULT_K)));

        $recommendationPreferences = $this->recommendationService->encodePreferences([
            'specialization' => $request->input('pref_specialization'),
            'consultation_type' => $validatedType,
            'k' => $requestedK,
        ]);

        $recommendations = $isRecommendationActive
            ? $this->recommendationService->getTopK($recommendationPreferences, $requestedK)
            : collect();

        $recommendationMeta = $this->recommendationService->getModelMetadata();

        return view('user.psikolog.index', compact(
            'psikologs',
            'specializations',
            'recommendations',
            'recommendationPreferences',
            'recommendationMeta',
            'isRecommendationActive'
        ));
    }

    public function recommendations(Request $request)
    {
        $request->merge([
            'recommend' => '1',
            'pref_specialization' => $request->input('pref_specialization', $request->input('specialization')),
            'pref_consultation_type' => $request->input('pref_consultation_type', $request->input('consultation_type')),
        ]);

        return $this->index($request);
    }

    public function show(Psikolog $psikolog)
    {
        if (!$psikolog->isVerified()) {
            abort(404);
        }

        $psikolog->load([
            'user',
            'schedules' => function ($q) {
                $q->whereDate('date', '>=', now()->toDateString())
                    ->where('is_available', true)
                    ->with(['bookings' => function ($bookingQuery) {
                        $bookingQuery->whereIn('status', ['pending', 'confirmed', 'rescheduled', 'completed']);
                    }])
                    ->orderBy('date')
                    ->orderBy('start_time');
            },
        ]);

        return view('user.psikolog.show', compact('psikolog'));
    }

    public function schedules(Psikolog $psikolog, Request $request)
    {
        if (!$psikolog->isVerified()) {
            abort(404);
        }

        $schedules = Schedule::where('psikolog_id', $psikolog->id)
            ->whereDate('date', '>=', now()->toDateString())
            ->where('is_available', true)
            ->whereDoesntHave('bookings', function ($q) {
                $q->whereIn('status', ['pending', 'confirmed', 'rescheduled', 'completed']);
            });

        if ($request->filled('type')) {
            $schedules->where('consultation_type', $request->type);
        }

        if ($request->filled('date')) {
            $schedules->whereDate('date', $request->date);
        }

        $schedules = $schedules->orderBy('date')->orderBy('start_time')->get();

        return response()->json($schedules);
    }
}
