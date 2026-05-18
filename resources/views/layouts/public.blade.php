<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Track Shipment') — {{ \App\Models\Setting::get('app_name', config('app.name')) }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.css"/>
    @stack('styles')
</head>
<body class="antialiased bg-slate-950 min-h-screen text-white">

    <header class="border-b border-slate-800">
        <div class="max-w-4xl mx-auto px-6 py-4 flex items-center">
            <a href="{{ route('track.index') }}" class="hover:opacity-80 transition-opacity">
                <span class="font-semibold text-white text-sm">{{ \App\Models\Setting::get('app_name', config('app.name')) }}</span>
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-12">
        @yield('content')
    </main>

    <footer class="max-w-4xl mx-auto px-6 py-8 border-t border-slate-800 text-center">
        <p class="text-xs text-slate-600">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('app_name', config('app.name')) }} · All rights reserved</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.min.js"></script>
    @stack('scripts')
</body>
</html>
