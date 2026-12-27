<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SensorLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SensorMonitoringController extends Controller
{
    /**
     * Display IoT DHT22 counseling room environment monitoring for Admin.
     */
    public function index(Request $request): View
    {
        $query = SensorLog::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $logs = $query->orderByDesc('recorded_at')->paginate(15);
        $latestLog = SensorLog::orderByDesc('recorded_at')->first();
        $alertCount = SensorLog::where('status', 'alert')->count();
        $warningCount = SensorLog::where('status', 'warning')->count();
        $normalCount = SensorLog::where('status', 'normal')->count();
        $avgTemp = round((float) (SensorLog::avg('temperature_c') ?? 0), 2);
        $avgHumidity = round((float) (SensorLog::avg('humidity_rh') ?? 0), 2);

        return view('admin.monitoring.index', compact(
            'logs',
            'latestLog',
            'alertCount',
            'warningCount',
            'normalCount',
            'avgTemp',
            'avgHumidity'
        ));
    }

    /**
     * Record a new DHT22 telemetry reading from Admin monitoring simulator/panel.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => 'required|string|max:64',
            'location' => 'required|string|max:255',
            'temperature_c' => 'required|numeric|between:-10,60',
            'humidity_rh' => 'required|numeric|between:0,100',
        ]);

        $temp = (float) $validated['temperature_c'];
        $rh = (float) $validated['humidity_rh'];
        $status = SensorLog::evaluateStatus($temp, $rh);

        SensorLog::create([
            'device_id' => $validated['device_id'],
            'location' => $validated['location'],
            'temperature_c' => $temp,
            'humidity_rh' => $rh,
            'status' => $status,
            'recorded_at' => now(),
        ]);

        return redirect()->route('admin.monitoring.index')
            ->with('success', "Data sensor berhasil dicatat dengan status {$status}.");
    }

    /**
     * Display read-only counseling room IoT monitoring summary for Pemerintah.
     */
    public function pemerintahIndex(): View
    {
        $logs = SensorLog::orderByDesc('recorded_at')->paginate(15);
        $latestLog = SensorLog::orderByDesc('recorded_at')->first();
        $alertCount = SensorLog::where('status', 'alert')->count();
        $warningCount = SensorLog::where('status', 'warning')->count();
        $normalCount = SensorLog::where('status', 'normal')->count();
        $avgTemp = round((float) (SensorLog::avg('temperature_c') ?? 0), 2);
        $avgHumidity = round((float) (SensorLog::avg('humidity_rh') ?? 0), 2);

        return view('pemerintah.monitoring.index', compact(
            'logs',
            'latestLog',
            'alertCount',
            'warningCount',
            'normalCount',
            'avgTemp',
            'avgHumidity'
        ));
    }
}
