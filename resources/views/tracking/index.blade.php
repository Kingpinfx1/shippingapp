@extends('layouts.public')
@section('title', 'Track Your Shipment')

@section('content')

<div class="text-center mb-14">
    <div class="inline-flex items-center gap-2 px-3 py-1 bg-violet-600/10 border border-violet-500/20 rounded-full text-violet-400 text-xs font-semibold uppercase tracking-widest mb-6">
        <span class="w-1.5 h-1.5 rounded-full bg-violet-400 animate-pulse"></span>
        Live Tracking
    </div>
    <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4 tracking-tight">
        Where is your package?
    </h1>
    <p class="text-slate-400 text-lg max-w-md mx-auto">
        Enter your tracking number to get real-time updates on your shipment.
    </p>
</div>

<div class="max-w-xl mx-auto">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 sm:p-8 shadow-2xl shadow-black/50">
        <form onsubmit="
            event.preventDefault();
            var n = document.getElementById('tracking_number').value.trim().toUpperCase();
            if (n) window.location.href = '/track/' + encodeURIComponent(n);
        ">
            <label for="tracking_number" class="block text-xs font-semibold text-slate-300 uppercase tracking-widest mb-3">
                Tracking Number
            </label>
            <div class="flex gap-3">
                <input id="tracking_number" type="text"
                       placeholder="SHP-XXXXXXXX"
                       autofocus
                       class="flex-1 bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-3.5 text-sm placeholder-slate-600
                              focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all uppercase placeholder:normal-case font-mono">
                <button type="submit"
                        class="px-6 py-3.5 bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold rounded-xl
                               transition-colors shadow-lg shadow-violet-900/40 whitespace-nowrap">
                    Track
                </button>
            </div>
            <p class="text-xs text-slate-400 mt-3">Example: <span class="font-mono text-slate-300">SHP-A3FK92BX</span></p>
        </form>
    </div>

    <!-- Features row -->
    <div class="grid grid-cols-3 gap-4 mt-8">
        @foreach([
            ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Real-time status'],
            ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Delivery ETA'],
            ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'label' => 'Carrier info'],
        ] as $f)
        <div class="text-center">
            <div class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center mx-auto mb-2">
                <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/>
                </svg>
            </div>
            <p class="text-xs text-slate-300">{{ $f['label'] }}</p>
        </div>
        @endforeach
    </div>
</div>

@endsection
