<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'location',
        'temperature_c',
        'humidity_rh',
        'status',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'temperature_c' => 'float',
            'humidity_rh' => 'float',
            'recorded_at' => 'datetime',
        ];
    }

    /**
     * Evaluate comfort threshold for counseling room DHT22 telemetry.
     */
    public static function evaluateStatus(float $temperatureC, float $humidityRh): string
    {
        if ($temperatureC < 18.0 || $temperatureC > 32.0 || $humidityRh < 30.0 || $humidityRh > 75.0) {
            return 'alert';
        }

        if ($temperatureC < 20.0 || $temperatureC > 28.0 || $humidityRh < 40.0 || $humidityRh > 65.0) {
            return 'warning';
        }

        return 'normal';
    }
}
