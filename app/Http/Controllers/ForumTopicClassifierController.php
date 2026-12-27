<?php

namespace App\Http\Controllers;

use App\Services\ForumTopicClassifierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ForumTopicClassifierController extends Controller
{
    public function __construct(
        private readonly ForumTopicClassifierService $classifier
    ) {}

    /**
     * Predict standardized forum topic category using TF-IDF + Multinomial Naive Bayes.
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
