<?php

namespace Tests\Feature;

use App\Services\WeatherForecast;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WeatherForecastTest extends TestCase
{
    public function test_forecast_is_mapped_and_cached(): void
    {
        config(['services.weather.key' => 'test-key', 'cache.default' => 'array']);
        Cache::flush();
        $condition = ['text' => 'Sunny', 'icon' => '//cdn.weatherapi.com/weather/64x64/day/113.png'];
        $days = [];
        foreach (range(0, 2) as $offset) {
            $days[] = ['date' => now('Indian/Maldives')->addDays($offset)->toDateString(), 'day' => ['maxtemp_c' => 30, 'mintemp_c' => 26, 'condition' => $condition]];
        }
        Http::fake(['api.weatherapi.com/*' => Http::response(['current' => ['temp_c' => 28.2, 'condition' => $condition], 'forecast' => ['forecastday' => $days]])]);
        $forecast = app(WeatherForecast::class)->days();
        $this->assertCount(3, $forecast);
        $this->assertSame(28, $forecast[0]['temperature']);
        $this->assertSame(30, $forecast[1]['temperature']);
        $this->assertSame($forecast, app(WeatherForecast::class)->days());
        Http::assertSentCount(1);
    }

    public function test_missing_key_and_api_failure_hide_widget(): void
    {
        config(['services.weather.key' => null, 'cache.default' => 'array']);
        Cache::flush();
        Http::fake(['*' => Http::response([], 403)]);
        $this->assertSame([], app(WeatherForecast::class)->days());
        Http::assertNothingSent();
        config(['services.weather.key' => 'test-key']);
        $this->assertSame([], app(WeatherForecast::class)->days());
        $this->assertSame([], app(WeatherForecast::class)->days());
        Http::assertSentCount(1);
    }
}
