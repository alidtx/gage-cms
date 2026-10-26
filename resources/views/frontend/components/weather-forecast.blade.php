@php
    $location = $location ?? 'Malé';
    $forecast = $forecast ?? [
        ['label' => 'Today', 'temperature' => 29, 'low' => 27, 'condition' => 'Light rain'],
        ['label' => 'Tomorrow', 'temperature' => 29, 'low' => 27, 'condition' => 'Light rain'],
        ['label' => 'In 2 days', 'temperature' => 30, 'low' => 28, 'condition' => 'Partly cloudy'],
    ];
@endphp
<aside class="weather-forecast" aria-label="{{ $location }} three-day weather forecast{{ ($preview ?? true) ? ' — sample data' : '' }}">
    @foreach (array_slice($forecast, 0, 3) as $day)
        <div class="weather-day" title="{{ $day['condition'] }}">
            <span class="weather-day-label">{{ $day['label'] }}</span>
            <div class="weather-reading">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @if ($day['condition'] === 'Partly cloudy')
                        <circle cx="9" cy="8" r="3" /><path d="M9 2V1M3 8H1M4 3 3 2M14 3l1-1M15 8h2" />
                        <path d="M7 19h11a4 4 0 0 0 0-8 5 5 0 0 0-9-1 4.5 4.5 0 0 0-2 9Z" />
                    @else
                        <path d="M6 16a4 4 0 0 1-1-8 6 6 0 0 1 11-2 5 5 0 0 1 2 10M8 19l-1 2m6-3-1 2m6-1-1 2" />
                    @endif
                </svg>
                <strong>{{ $day['temperature'] }}°C</strong>
                @if (!$loop->first)<span class="weather-low">/ {{ $day['low'] }}°</span>@endif
            </div>
            @if ($loop->first)<span class="weather-condition">{{ $day['condition'] }}</span>@endif
        </div>
    @endforeach
</aside>
