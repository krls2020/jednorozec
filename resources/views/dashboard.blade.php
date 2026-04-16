<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); min-height: 100vh; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
        .glass-light { background: rgba(255,255,255,0.08); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.12); }
    </style>
</head>
<body class="text-white font-sans antialiased">
    <div class="max-w-6xl mx-auto px-4 py-8">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Weather Dashboard</h1>
                <p class="text-slate-400 mt-1">{{ $weather['location'] ?? 'Praha, CZ' }}</p>
            </div>
            <div class="text-right text-slate-400 text-sm">
                <p>{{ now()->setTimezone('Europe/Prague')->format('l, j. F Y') }}</p>
                <p>{{ now()->setTimezone('Europe/Prague')->format('H:i') }}</p>
            </div>
        </div>

        @if($weather['error'] ?? true)
            <div class="glass rounded-2xl p-8 text-center">
                <p class="text-xl text-red-400">Nepodařilo se načíst data o počasí</p>
                <p class="text-slate-400 mt-2">Zkuste to prosím později</p>
            </div>
        @else
            {{-- Current Weather --}}
            <div class="glass rounded-2xl p-8 mb-6">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="flex items-center gap-6">
                        <span class="text-7xl">{{ $weather['current']['icon'] }}</span>
                        <div>
                            <div class="text-6xl font-light">{{ round($weather['current']['temperature']) }}<span class="text-3xl text-slate-400">°C</span></div>
                            <p class="text-xl text-slate-300 mt-1">{{ $weather['current']['description'] }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-x-12 gap-y-4 mt-6 md:mt-0">
                        <div>
                            <p class="text-slate-400 text-sm">Pocitová teplota</p>
                            <p class="text-xl font-semibold">{{ round($weather['current']['feels_like']) }}°C</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-sm">Vlhkost</p>
                            <p class="text-xl font-semibold">{{ $weather['current']['humidity'] }}%</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-sm">Vítr</p>
                            <p class="text-xl font-semibold">{{ round($weather['current']['wind_speed']) }} km/h</p>
                        </div>
                        <div>
                            <p class="text-slate-400 text-sm">Směr větru</p>
                            <p class="text-xl font-semibold">{{ round($weather['current']['wind_direction']) }}°</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Hourly Forecast --}}
            <div class="glass rounded-2xl p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4 text-slate-300">Hodinová předpověď</h2>
                <div class="flex gap-3 overflow-x-auto pb-2">
                    @foreach($weather['hourly'] as $hour)
                        <div class="glass-light rounded-xl p-3 min-w-[80px] text-center flex-shrink-0">
                            <p class="text-slate-400 text-xs">{{ $hour['time'] }}</p>
                            <p class="text-2xl my-1">{{ $hour['icon'] }}</p>
                            <p class="font-semibold">{{ round($hour['temperature']) }}°</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 7-Day Forecast --}}
            <div class="glass rounded-2xl p-6">
                <h2 class="text-lg font-semibold mb-4 text-slate-300">7denní předpověď</h2>
                <div class="space-y-3">
                    @foreach($weather['daily'] as $day)
                        <div class="glass-light rounded-xl p-4 flex items-center justify-between">
                            <div class="flex items-center gap-4 w-48">
                                <span class="text-2xl">{{ $day['icon'] }}</span>
                                <div>
                                    <p class="font-medium">{{ $day['date'] }}</p>
                                    <p class="text-sm text-slate-400">{{ $day['description'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="text-center">
                                    <p class="text-xs text-slate-400">Východ</p>
                                    <p class="text-sm">{{ $day['sunrise'] }}</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-slate-400">Západ</p>
                                    <p class="text-sm">{{ $day['sunset'] }}</p>
                                </div>
                                <div class="flex items-center gap-3 w-32 justify-end">
                                    <span class="text-blue-400">{{ round($day['min']) }}°</span>
                                    <div class="w-16 h-1.5 rounded-full bg-gradient-to-r from-blue-500 to-orange-500"></div>
                                    <span class="text-orange-400">{{ round($day['max']) }}°</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <p class="text-center text-slate-500 text-sm mt-6">
                Data z Open-Meteo API &bull; Aktualizováno každých 15 minut &bull; Powered by Laravel on Zerops
            </p>
        @endif
    </div>
</body>
</html>
