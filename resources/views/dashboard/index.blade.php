@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Overview</h1>
    <p class="text-sm text-slate-400 mt-1">All shipment activity at a glance</p>
</div>

{{-- Stat Cards --}}
@php
$cards = [
    [
        'label' => 'Total Shipments', 'value' => $stats['total'],
        'icon'  => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        'iconBg' => 'bg-slate-100', 'iconColor' => 'text-slate-600',
        'border' => 'border-slate-200',
    ],
    [
        'label' => 'Pending', 'value' => $stats['pending'],
        'icon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'iconBg' => 'bg-amber-50', 'iconColor' => 'text-amber-500',
        'border' => 'border-amber-100',
    ],
    [
        'label' => 'In Transit', 'value' => $stats['in_transit'],
        'icon'  => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0',
        'iconBg' => 'bg-violet-50', 'iconColor' => 'text-violet-600',
        'border' => 'border-violet-100',
    ],
    [
        'label' => 'Delivered', 'value' => $stats['delivered'],
        'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'iconBg' => 'bg-emerald-50', 'iconColor' => 'text-emerald-600',
        'border' => 'border-emerald-100',
    ],
    [
        'label' => 'Cancelled', 'value' => $stats['cancelled'],
        'icon'  => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
        'iconBg' => 'bg-rose-50', 'iconColor' => 'text-rose-500',
        'border' => 'border-rose-100',
    ],
];
@endphp

<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
    @foreach($cards as $card)
    <div class="bg-white rounded-2xl border {{ $card['border'] }} p-5 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl {{ $card['iconBg'] }} flex items-center justify-center">
                <svg class="w-4 h-4 {{ $card['iconColor'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-slate-900">{{ $card['value'] }}</p>
        <p class="text-xs text-slate-400 font-medium mt-1">{{ $card['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Recent Shipments --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-slate-900">Recent Shipments</h2>
            <p class="text-xs text-slate-400 mt-0.5">Last 5 created</p>
        </div>
        <a href="{{ route('shipments.index') }}"
           class="inline-flex items-center gap-1 text-xs font-semibold text-violet-600 hover:text-violet-700 transition-colors">
            View all
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    <div class="overflow-x-auto">
    <table class="w-full text-sm min-w-[560px]">
        <thead>
            <tr class="text-xs font-semibold text-slate-400 uppercase tracking-widest border-b border-slate-100 bg-slate-50/50">
                <th class="px-6 py-3 text-left">Tracking #</th>
                <th class="px-6 py-3 text-left">Recipient</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Carrier</th>
                <th class="px-6 py-3 text-left">Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recent as $shipment)
            <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4 font-mono text-xs text-slate-600 font-medium">{{ $shipment->tracking_number }}</td>
                <td class="px-6 py-4 text-slate-800 font-medium">{{ $shipment->recipient_name }}</td>
                <td class="px-6 py-4">
                    @include('shipments._status_badge', ['status' => $shipment->status])
                </td>
                <td class="px-6 py-4 text-slate-500">{{ $shipment->carrier }}</td>
                <td class="px-6 py-4 text-slate-400 text-xs">{{ $shipment->created_at->diffForHumans() }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-16 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-slate-500 mb-1">No shipments yet</p>
                    <a href="{{ route('shipments.create') }}" class="text-sm text-violet-600 hover:text-violet-700 font-medium">
                        Create your first shipment →
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>{{-- /overflow-x-auto --}}
</div>

@endsection
