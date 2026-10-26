<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherForecast
{
    /** @return array<int, array{label: string, temperature: int, low: int, condition: string, icon: string}> */
    public function days(): array
    {
        $key = config('services.weather.key');
        if (! $key) {
            return [];
        }
        $today = now('Indian/Maldives')->toDateString();

        return Cache::remember('weather.male.'.$today, 900, function () use ($key, $today): array {
            try {
                $response = Http::acceptJson()->connectTimeout(2)->timeout(4)
                    ->get('https://api.weatherapi.com/v1/forecast.json', [
                        'key' => $key, 'q' => '4.1755,73.5093', 'days' => 3, 'aqi' => 'no', 'alerts' => 'no',
                    ]);
                if (! $response->successful()) {
                    return [];
                }
                $data = $response->json();
                $days = data_get($data, 'forecast.forecastday', []);
                if (count($days) < 3 || ($days[0]['date'] ?? '') !== $today) {
                    return [];
                }
                $result = [];
                foreach (array_slice($days, 0, 3) as $index => $day) {
                    $temperature = $index === 0 ? data_get($data, 'current.temp_c') : data_get($day, 'day.maxtemp_c');
                    $low = data_get($day, 'day.mintemp_c');
                    $condition = $index === 0 ? data_get($data, 'current.condition') : data_get($day, 'day.condition');
                    if (! is_numeric($temperature) || ! is_numeric($low) || ! is_array($condition)) {
                        return [];
                    }
                    $icon = $condition['icon'] ?? '';
                    $result[] = [
                        'label' => ['Today', 'Tomorrow', 'In 2 days'][$index],
                        'temperature' => (int) round($temperature), 'low' => (int) round($low),
                        'condition' => (string) ($condition['text'] ?? ''),
                        'icon' => preg_match('~^//cdn\.weatherapi\.com/weather/64x64/(day|night)/[0-9]+\.png$~', $icon) ? 'https:'.$icon : '',
                    ];
                }

                return $result;
            } catch (ConnectionException) {
                return [];
            }
        });
    }
}
