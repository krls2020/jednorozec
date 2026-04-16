<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $weather = Cache::remember('weather_data', 900, function () {
            return $this->fetchWeather();
        });

        return view('dashboard', ['weather' => $weather]);
    }

    private function fetchWeather(): array
    {
        $response = Http::get('https://api.open-meteo.com/v1/forecast', [
            'latitude' => 50.0755,
            'longitude' => 14.4378,
            'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m,wind_direction_10m',
            'hourly' => 'temperature_2m,weather_code',
            'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,sunrise,sunset',
            'timezone' => 'Europe/Prague',
            'forecast_days' => 7,
        ]);

        if ($response->failed()) {
            return ['error' => true];
        }

        $data = $response->json();

        return [
            'error' => false,
            'current' => [
                'temperature' => $data['current']['temperature_2m'],
                'feels_like' => $data['current']['apparent_temperature'],
                'humidity' => $data['current']['relative_humidity_2m'],
                'wind_speed' => $data['current']['wind_speed_10m'],
                'wind_direction' => $data['current']['wind_direction_10m'],
                'weather_code' => $data['current']['weather_code'],
                'description' => $this->weatherCodeToDescription($data['current']['weather_code']),
                'icon' => $this->weatherCodeToIcon($data['current']['weather_code']),
            ],
            'hourly' => collect($data['hourly']['time'])
                ->zip($data['hourly']['temperature_2m'], $data['hourly']['weather_code'])
                ->take(24)
                ->map(fn ($item) => [
                    'time' => \Carbon\Carbon::parse($item[0])->format('H:i'),
                    'temperature' => $item[1],
                    'weather_code' => $item[2],
                    'icon' => $this->weatherCodeToIcon($item[2]),
                ])
                ->values()
                ->all(),
            'daily' => collect($data['daily']['time'])
                ->zip(
                    $data['daily']['temperature_2m_max'],
                    $data['daily']['temperature_2m_min'],
                    $data['daily']['weather_code'],
                    $data['daily']['sunrise'],
                    $data['daily']['sunset'],
                )
                ->map(fn ($item) => [
                    'date' => \Carbon\Carbon::parse($item[0])->format('D, M j'),
                    'max' => $item[1],
                    'min' => $item[2],
                    'weather_code' => $item[3],
                    'description' => $this->weatherCodeToDescription($item[3]),
                    'icon' => $this->weatherCodeToIcon($item[3]),
                    'sunrise' => \Carbon\Carbon::parse($item[4])->format('H:i'),
                    'sunset' => \Carbon\Carbon::parse($item[5])->format('H:i'),
                ])
                ->values()
                ->all(),
            'location' => 'Praha, CZ',
        ];
    }

    private function weatherCodeToDescription(int $code): string
    {
        return match (true) {
            $code === 0 => 'Jasno',
            $code <= 3 => 'Polojasno',
            $code <= 48 => 'Mlha',
            $code <= 57 => 'Mrholení',
            $code <= 67 => 'Déšť',
            $code <= 77 => 'Sněžení',
            $code <= 82 => 'Přeháňky',
            $code <= 86 => 'Sněhové přeháňky',
            $code <= 99 => 'Bouřka',
            default => 'Neznámé',
        };
    }

    private function weatherCodeToIcon(int $code): string
    {
        return match (true) {
            $code === 0 => '☀️',
            $code <= 3 => '⛅',
            $code <= 48 => '🌫️',
            $code <= 57 => '🌦️',
            $code <= 67 => '🌧️',
            $code <= 77 => '❄️',
            $code <= 82 => '🌧️',
            $code <= 86 => '🌨️',
            $code <= 99 => '⛈️',
            default => '❓',
        };
    }
}
