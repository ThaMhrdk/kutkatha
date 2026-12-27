<?php

namespace App\Http\Controllers\Api;

use App\Models\SensorLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SensorLogController extends ApiController
{
    /**
     * Return paginated ESP32/DHT22 counseling room telemetry logs.
     */
    public function index(Request $request): JsonResponse
    {
        $query = SensorLog::orderByDesc('recorded_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $logs = $query->paginate($this->resolvePerPage($request, 20));

        return $this->paginated($logs, 'Daftar log sensor DHT22 berhasil diambil.');
    }

    /**
     * Ingest telemetry payload from ESP32 + DHT22 gateway.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_id' => 'required|string|max:64',
            'location' => 'nullable|string|max:255',
            'temperature_c' => 'required|numeric|between:-10,60',
            'humidity_rh' => 'required|numeric|between:0,100',
            'recorded_at' => 'nullable|date',
        ]);

        $temp = (float) $validated['temperature_c'];
        $rh = (float) $validated['humidity_rh'];
        $status = SensorLog::evaluateStatus($temp, $rh);

        $log = SensorLog::create([
            'device_id' => $validated['device_id'],
            'location' => $validated['location'] ?? 'Ruang Konseling Kutai Kartanegara',
            'temperature_c' => $temp,
            'humidity_rh' => $rh,
            'status' => $status,
            'recorded_at' => $validated['recorded_at'] ?? now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Telemetri sensor berhasil disimpan.',
            'data' => $log,
        ], 201);
    }
}
