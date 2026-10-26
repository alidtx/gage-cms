@if (!empty($forecast))
<aside class="weather-forecast" aria-label="Malé three-day weather forecast">
    @foreach ($forecast as $day)
        <div class="weather-day" title="{{ $day['condition'] }}">
            <span class="weather-day-label">{{ $day['label'] }}</span>
            <div class="weather-reading">
                @if ($day['icon'])<img src="{{ $day['icon'] }}" width="22" height="22" alt="{{ $day['condition'] }}">@endif
                <strong>{{ $day['temperature'] }}°C</strong>
                @if (!$loop->first)<span class="weather-low">/ {{ $day['low'] }}°</span>@endif
            </div>
        </div>
    @endforeach
    {{-- <a href="https://www.weatherapi.com/" target="_blank" rel="noopener noreferrer" class="weather-credit">WeatherAPI.com</a> --}}
</aside>
@endif
