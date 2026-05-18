@extends('layouts.public')
@section('title', 'Tracking — ' . $shipment->tracking_number)

@push('styles')
<style>
@keyframes drive {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    25%       { transform: translateX(-50%) translateY(-2px); }
    75%       { transform: translateX(-50%) translateY(1px); }
}
.truck-driving { animation: drive 0.6s ease-in-out infinite; }

@media print {
    header, footer, .no-print { display: none !important; }
    body { background: #fff !important; color: #000 !important; }
    main { padding: 0 !important; max-width: 100% !important; }
    .bg-slate-900, .bg-slate-800\/50 {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
    }
    .text-white, .text-slate-300, .text-slate-400 { color: #1e293b !important; }
    .text-slate-500 { color: #475569 !important; }
    .rounded-2xl, .rounded-xl { border-radius: 8px !important; }
    .border-slate-800 { border-color: #e2e8f0 !important; }
    .ring-1, [class*="ring-"] { box-shadow: none !important; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>
@endpush

@section('content')

<div class="flex items-center justify-between mb-8 no-print">
    <a href="{{ route('track.index') }}"
       class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-white transition-colors group">
        <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Track another shipment
    </a>
    <button onclick="window.print()"
            class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 hover:text-white text-xs font-semibold rounded-xl transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        Print
    </button>
</div>

{{-- Status Hero --}}
@php
$statusConfig = [
    'pending'    => ['label' => 'Pending',    'dot' => 'bg-amber-400',   'ring' => 'ring-amber-400/20',   'text' => 'text-amber-400',   'bg' => 'bg-amber-400/10'],
    'in_transit' => ['label' => 'In Transit', 'dot' => 'bg-violet-400',  'ring' => 'ring-violet-400/20',  'text' => 'text-violet-400',  'bg' => 'bg-violet-400/10'],
    'delivered'  => ['label' => 'Delivered',  'dot' => 'bg-emerald-400', 'ring' => 'ring-emerald-400/20', 'text' => 'text-emerald-400', 'bg' => 'bg-emerald-400/10'],
    'cancelled'  => ['label' => 'Cancelled',  'dot' => 'bg-rose-400',    'ring' => 'ring-rose-400/20',    'text' => 'text-rose-400',    'bg' => 'bg-rose-400/10'],
];
$sc = $statusConfig[$shipment->status] ?? $statusConfig['pending'];
@endphp

<div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 sm:p-8 mb-4">
    <div class="flex items-start justify-between flex-wrap gap-4">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Tracking Number</p>
            <p class="text-2xl sm:text-3xl font-bold font-mono text-white tracking-wide break-all">{{ $shipment->tracking_number }}</p>
            <p class="text-sm text-slate-300 mt-2">
                Carrier: <span class="text-white font-medium">{{ $shipment->carrier }}</span>
            </p>
        </div>
        <div>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full {{ $sc['bg'] }} ring-1 {{ $sc['ring'] }}">
                <span class="w-2 h-2 rounded-full {{ $sc['dot'] }} {{ $shipment->status === 'in_transit' ? 'animate-pulse' : '' }}"></span>
                <span class="text-sm font-semibold {{ $sc['text'] }}">{{ $sc['label'] }}</span>
            </div>
            <p class="text-xs text-slate-400 mt-2">Updated {{ $shipment->updated_at->diffForHumans() }}</p>
        </div>
    </div>
</div>

{{-- Status Steps --}}
<div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-6 mb-4">
    <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-6">Shipment Progress</h2>
    @php
    $steps = [
        ['key' => 'pending',    'label' => 'Order Placed',   'sub' => 'Shipment registered'],
        ['key' => 'in_transit', 'label' => 'In Transit',     'sub' => 'Package on the way'],
        ['key' => 'delivered',  'label' => 'Delivered',      'sub' => 'Package received'],
    ];
    $order = ['pending' => 0, 'in_transit' => 1, 'delivered' => 2, 'cancelled' => -1];
    $currentIdx = $order[$shipment->status] ?? 0;
    @endphp

    @php
    $truckTarget = match($shipment->status) {
        'in_transit' => '50%',
        'delivered'  => '83.3%',
        default      => '16.7%',
    };
    $truckColor = match($shipment->status) {
        'in_transit' => '#a78bfa',
        'delivered'  => '#34d399',
        default      => '#94a3b8',
    };
    @endphp

    @if($shipment->status === 'cancelled')
        <div class="flex items-center gap-3 p-4 bg-rose-500/10 border border-rose-500/20 rounded-xl">
            <svg class="w-5 h-5 text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-rose-400">Shipment Cancelled</p>
                <p class="text-xs text-slate-300 mt-0.5">This shipment has been cancelled</p>
            </div>
        </div>
    @else
    {{-- Stepper with truck --}}
    <div class="relative pt-10">
        {{-- Truck marker --}}
        <div id="truck-marker"
             class="absolute top-0 -translate-x-1/2 flex flex-col items-center"
             style="left: 16.7%; transition: left 1.3s cubic-bezier(0.4,0,0.2,1);">
            <svg id="truck-icon" width="28" height="28" viewBox="0 0 24 24" fill="none"
                 stroke="{{ $truckColor }}" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 3h13v13H1z"/>
                <path d="M14 8h4l3 3v5h-7V8z"/>
                <circle cx="5.5" cy="18.5" r="2.5"/>
                <circle cx="18.5" cy="18.5" r="2.5"/>
            </svg>
            <div class="w-px h-2 mt-0.5" style="background:{{ $truckColor }};opacity:0.4"></div>
        </div>

        <div class="flex items-center">
            @foreach($steps as $i => $step)
            @php $done = $i <= $currentIdx; $active = $i === $currentIdx; @endphp
            <div class="flex-1 flex flex-col items-center">
                <div class="flex items-center w-full">
                    @if($i > 0)
                    <div class="flex-1 h-0.5 {{ $i <= $currentIdx ? 'bg-violet-600' : 'bg-slate-800' }} transition-all"></div>
                    @endif
                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 ring-4
                        {{ $done ? ($active ? 'bg-violet-600 ring-violet-600/20' : 'bg-emerald-500 ring-emerald-500/20') : 'bg-slate-800 ring-slate-800' }}">
                        @if($done && !$active)
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        @elseif($active)
                            <span class="w-2.5 h-2.5 rounded-full bg-white animate-pulse"></span>
                        @else
                            <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                        @endif
                    </div>
                    @if($i < count($steps) - 1)
                    <div class="flex-1 h-0.5 {{ $i < $currentIdx ? 'bg-violet-600' : 'bg-slate-800' }} transition-all"></div>
                    @endif
                </div>
                <div class="mt-3 text-center px-1">
                    <p class="text-[10px] sm:text-xs font-semibold {{ $done ? 'text-white' : 'text-slate-500' }} leading-tight">{{ $step['label'] }}</p>
                    <p class="text-xs text-slate-400 mt-0.5 hidden sm:block">{{ $step['sub'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

{{-- Live Route Map --}}
<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden mb-4 no-print">
    <div class="px-6 py-4 border-b border-slate-800 flex items-center gap-2.5">
        <span class="w-2 h-2 rounded-full bg-violet-500 {{ $shipment->status === 'in_transit' ? 'animate-pulse' : '' }}"></span>
        <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Live Route</h2>
        <span class="ml-auto text-xs text-slate-400">
            {{ $shipment->sender_city }} → {{ $shipment->recipient_city }}
        </span>
    </div>
    <div id="shipment-map" style="height:280px;width:100%;background:#0f172a;display:flex;align-items:center;justify-content:center">
        <span id="map-status" style="color:#94a3b8;font-size:13px">Loading map…</span>
    </div>
    <style>
        #shipment-map.ready { display: block; }
        .leaflet-control-attribution { background:rgba(15,23,42,.85)!important;color:#475569!important; }
        .leaflet-control-attribution a { color:#6366f1!important; }
        .leaflet-bar a { background:#1e293b!important;color:#94a3b8!important;border-color:#334155!important; }
        .leaflet-bar a:hover { background:#334155!important;color:#e2e8f0!important; }
        @keyframes pkg-pulse {
            0%,100% { box-shadow:0 0 0 4px rgba(124,58,237,.4); }
            50%      { box-shadow:0 0 0 10px rgba(124,58,237,0); }
        }
        .pkg-dot { animation:pkg-pulse 2s ease-in-out infinite; }
    </style>
</div>

@push('scripts')
<script>
// Animate truck to its position after a short delay so the transition is visible
(function () {
    const marker = document.getElementById('truck-marker');
    if (!marker) return;
    setTimeout(function () {
        marker.style.left = '{{ $truckTarget }}';
        @if($shipment->status === 'in_transit')
        marker.classList.add('truck-driving');
        @endif
    }, 200);
})();

(async function () {
    const status$ = document.getElementById('map-status');
    const setStatus = t => { if (status$) status$.textContent = t; };

    setStatus('Step 1: Script running…');

    if (typeof L === 'undefined') {
        setStatus('Error: Leaflet library failed to load. Please refresh the page.');
        return;
    }

    setStatus('Step 2: Leaflet OK — geocoding locations…');

    const fromCity    = @json($shipment->sender_city);
    const fromState   = @json($shipment->sender_state);
    const fromCountry = @json($shipment->sender_country);
    const toCity      = @json($shipment->recipient_city);
    const toState     = @json($shipment->recipient_state);
    const toCountry   = @json($shipment->recipient_country);
    const status      = @json($shipment->status);
    const createdMs   = {{ $shipment->created_at->timestamp }} * 1000;
    const estMs       = {{ $shipment->estimated_delivery_date ? $shipment->estimated_delivery_date->timestamp * 1000 : 'null' }};

    async function geocode(city, state, country) {
        const queries = [
            [city, state, country].filter(Boolean).join(', '),
            [city, state].filter(Boolean).join(', '),
            city,
        ];
        for (const q of queries) {
            if (!q) continue;
            try {
                const r = await fetch('https://photon.komoot.io/api/?q=' + encodeURIComponent(q) + '&limit=1');
                const d = await r.json();
                const f = d.features?.[0];
                if (f) return [f.geometry.coordinates[1], f.geometry.coordinates[0]];
            } catch (e) { /* try next query */ }
        }
        return null;
    }

    let origin, dest;
    try {
        [origin, dest] = await Promise.all([
            geocode(fromCity, fromState, fromCountry),
            geocode(toCity, toState, toCountry),
        ]);
    } catch (e) { setStatus('Error during geocoding: ' + e.message); return; }

    const el = document.getElementById('shipment-map');
    if (!origin || !dest) {
        setStatus(`Geocoding failed — origin: ${JSON.stringify(origin)}, dest: ${JSON.stringify(dest)}. Cities: "${fromCity}" → "${toCity}"`);
        return;
    }

    setStatus('Step 3: Coordinates found — rendering map…');

    el.innerHTML = '';
    el.className = 'ready';

    const map = L.map(el, { scrollWheelZoom: false, zoomControl: true });
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd', maxZoom: 19,
    }).addTo(map);

    L.polyline([origin, dest], { color:'#7c3aed', weight:2.5, dashArray:'6 9', opacity:0.6 }).addTo(map);

    function pin(dotColor, shadowColor, textColor, label, size) {
        size = size || 12;
        return L.divIcon({
            className: '',
            html: `<div style="display:flex;flex-direction:column;align-items:center;gap:3px">
                <div style="width:${size}px;height:${size}px;border-radius:50%;background:${dotColor};border:2px solid rgba(255,255,255,.25);box-shadow:0 0 0 5px ${shadowColor}"></div>
                <span style="background:#0f172a;color:${textColor};font-size:9px;font-weight:700;letter-spacing:.06em;padding:2px 6px;border-radius:4px;border:1px solid #1e293b;white-space:nowrap;text-transform:uppercase">${label}</span>
            </div>`,
            iconSize: [60, 34], iconAnchor: [30, size / 2],
        });
    }

    L.marker(origin, { icon: pin('#475569','rgba(71,85,105,.25)','#94a3b8','From') })
     .addTo(map).bindPopup(`<b style="color:#e2e8f0">Origin</b><br><span style="color:#94a3b8;font-size:12px">${fromCity}</span>`);

    L.marker(dest, { icon: pin('#10b981','rgba(16,185,129,.25)','#34d399','To',14) })
     .addTo(map).bindPopup(`<b style="color:#e2e8f0">Destination</b><br><span style="color:#94a3b8;font-size:12px">${toCity}</span>`);

    if (status === 'in_transit') {
        let progress = 0.5;
        if (estMs) {
            const total   = estMs - createdMs;
            const elapsed = Date.now() - createdMs;
            progress = Math.min(0.9, Math.max(0.1, elapsed / total));
        }
        const pkg = [origin[0] + (dest[0] - origin[0]) * progress, origin[1] + (dest[1] - origin[1]) * progress];
        L.marker(pkg, { icon: L.divIcon({
            className: '',
            html: `<div style="display:flex;flex-direction:column;align-items:center;gap:3px">
                <div class="pkg-dot" style="width:20px;height:20px;border-radius:50%;background:#7c3aed;border:2px solid #a78bfa;display:flex;align-items:center;justify-content:center">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span style="background:#4c1d95;color:#c4b5fd;font-size:9px;font-weight:700;letter-spacing:.06em;padding:2px 6px;border-radius:4px;border:1px solid #6d28d9;white-space:nowrap;text-transform:uppercase">Package</span>
            </div>`,
            iconSize: [60, 38], iconAnchor: [30, 10],
        })}).addTo(map).bindPopup(`<b style="color:#e2e8f0">Your Package</b><br><span style="color:#94a3b8;font-size:12px">In transit</span>`);
    }

    map.fitBounds(L.latLngBounds([origin, dest]), { padding: [40, 40] });
})();
</script>
@endpush

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">

    {{-- Delivery Dates --}}
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-6">
        <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-4">Delivery</h2>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-lg bg-slate-800 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm text-slate-300">Estimated</span>
                </div>
                <span class="text-sm font-semibold text-white">
                    {{ $shipment->estimated_delivery_date?->format('M d, Y') ?? '—' }}
                </span>
            </div>
            <div class="h-px bg-slate-800"></div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-lg {{ $shipment->actual_delivery_date ? 'bg-emerald-500/10' : 'bg-slate-800' }} flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 {{ $shipment->actual_delivery_date ? 'text-emerald-400' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-sm text-slate-300">Delivered</span>
                </div>
                <span class="text-sm font-semibold {{ $shipment->actual_delivery_date ? 'text-emerald-400' : 'text-slate-400' }}">
                    {{ $shipment->actual_delivery_date?->format('M d, Y') ?? 'Pending' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Recipient --}}
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-6">
        <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-4">Recipient</h2>
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-full bg-violet-600/20 border border-violet-500/20 flex items-center justify-center flex-shrink-0 text-violet-400 text-sm font-bold">
                {{ strtoupper(substr($shipment->recipient_name, 0, 1)) }}
            </div>
            <div>
                <p class="font-semibold text-white">{{ $shipment->recipient_name }}</p>
                <p class="text-sm text-slate-300 mt-0.5">{{ $shipment->recipient_city }}, {{ $shipment->recipient_state }}</p>
                <p class="text-sm text-slate-400">{{ $shipment->recipient_country }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Package Details --}}
<div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-6">
    <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-5">Package Details</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Weight',  'value' => $shipment->weight . ' kg'],
            ['label' => 'Length',  'value' => $shipment->length . ' cm'],
            ['label' => 'Width',   'value' => $shipment->width  . ' cm'],
            ['label' => 'Height',  'value' => $shipment->height . ' cm'],
        ] as $detail)
        <div class="bg-slate-800/50 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400 mb-1.5">{{ $detail['label'] }}</p>
            <p class="text-sm font-semibold text-white">{{ $detail['value'] }}</p>
        </div>
        @endforeach
    </div>
    @if($shipment->description)
    <div class="mt-4 p-4 bg-slate-800/50 border border-slate-800 rounded-xl">
        <p class="text-xs text-slate-400 mb-1.5">Description</p>
        <p class="text-sm text-slate-300">{{ $shipment->description }}</p>
    </div>
    @endif
</div>


{{-- Event Timeline --}}
@if($shipment->events->isNotEmpty())
<div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-6">
    <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-widest mb-6">Tracking History</h2>
    <div class="relative">
        {{-- Vertical line --}}
        <div class="absolute left-[7px] top-2 bottom-2 w-px bg-slate-800"></div>

        <div class="space-y-6">
            @foreach($shipment->events as $event)
            <div class="flex items-start gap-4 relative">
                <div class="w-3.5 h-3.5 rounded-full bg-violet-600 border-2 border-slate-900 ring-2 ring-violet-600/30 flex-shrink-0 mt-0.5 relative z-10"></div>
                <div class="flex-1 min-w-0 pb-1">
                    <p class="text-sm font-semibold text-white">{{ $event->title }}</p>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 mt-1">
                        @if($event->location)
                            <span class="text-xs text-slate-400">{{ $event->location }}</span>
                            <span class="text-slate-700 text-xs">·</span>
                        @endif
                        <span class="text-xs text-slate-500">{{ $event->occurred_at->format('M d, Y · g:i A') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
