<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ForumTopicClassifierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ForumTopicClassifierController extends Controller
{
    public function __construct(
        private readonly ForumTopicClassifierService $classifier
    ) {}

    /**
     * Classify forum topic text into one of 5 standardized KutKatha categories.
     */
    public function classify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10|max:10000',
        ]);

        $result = $this->classifier->classify(
            $validated['title'],
            $validated['description']
        );

        return response()->json([
            'success' => true,
            'message' => 'Prediksi kategori topik forum berhasil dihitung.',
            'data' => $result,
        ]);
    }
}
