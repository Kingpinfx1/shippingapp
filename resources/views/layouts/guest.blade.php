<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ \App\Models\Setting::get('app_name', config('app.name')) }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased min-h-screen bg-slate-950 flex">

    <!-- Left panel - branding -->
    <div class="hidden lg:flex lg:w-1/2 bg-slate-900 flex-col justify-between p-12 relative overflow-hidden">
        <!-- Background decoration -->
        <div class="absolute inset-0 bg-gradient-to-br from-violet-900/30 via-slate-900 to-slate-900"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-violet-600/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-violet-800/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-3xl"></div>

        <div class="relative z-10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-violet-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-white font-semibold text-lg">{{ \App\Models\Setting::get('app_name', config('app.name')) }}</span>
            </div>
        </div>

        <div class="relative z-10">
            <h1 class="text-4xl font-bold text-white leading-tight mb-4">
                Manage shipments<br>with confidence.
            </h1>
            <p class="text-slate-400 text-base leading-relaxed">
                Track, manage and deliver packages seamlessly.<br>Full visibility from dispatch to doorstep.
            </p>
        </div>

        <div class="relative z-10 flex items-center gap-4">
            <div class="flex -space-x-2">
                @foreach(['#7C3AED','#6D28D9','#5B21B6'] as $c)
                <div class="w-8 h-8 rounded-full border-2 border-slate-900 flex items-center justify-center text-white text-xs font-bold"
                     style="background:{{ $c }}">A</div>
                @endforeach
            </div>
            <p class="text-slate-400 text-sm">Trusted by shipping teams worldwide</p>
        </div>
    </div>

    <!-- Right panel - form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-8 bg-slate-950">
        <div class="w-full max-w-sm">
            <!-- Mobile brand -->
            <div class="lg:hidden flex items-center gap-3 mb-10">
                <div class="w-8 h-8 rounded-lg bg-violet-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <span class="text-white font-semibold">{{ \App\Models\Setting::get('app_name', config('app.name')) }}</span>
            </div>

            {{ $slot }}
        </div>
    </div>

</body>
</html>
