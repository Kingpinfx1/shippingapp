@extends('layouts.admin')
@section('title', 'Shipments')

@section('content')

<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Shipments</h1>
        <p class="text-sm text-slate-400 mt-1">{{ $shipments->total() }} total shipments</p>
    </div>
    <a href="{{ route('shipments.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm shadow-violet-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        New Shipment
    </a>
</div>

{{-- Search & Filter --}}
<form method="GET" action="{{ route('shipments.index') }}"
      class="bg-white rounded-2xl border border-slate-100 shadow-sm px-5 py-4 mb-6 flex flex-wrap gap-3 items-center">
    <div class="flex-1 min-w-0 relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
               placeholder="Search tracking # or recipient..."
               class="w-full border border-slate-200 rounded-xl pl-9 pr-4 py-2.5 text-sm text-slate-800 placeholder-slate-400
                      focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all">
    </div>

    <select name="status"
            class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700
                   focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all bg-white">
        <option value="">All Statuses</option>
        @foreach($statuses as $s)
            <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>
                {{ ucfirst(str_replace('_', ' ', $s)) }}
            </option>
        @endforeach
    </select>

    <button type="submit"
            class="px-5 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-slate-700 transition-colors">
        Filter
    </button>

    @if(!empty($filters['search']) || !empty($filters['status']))
        <a href="{{ route('shipments.index') }}"
           class="px-4 py-2.5 text-slate-500 text-sm font-medium rounded-xl hover:bg-slate-100 transition-colors">
            Clear
        </a>
    @endif
</form>

{{-- Shipment list --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

    {{-- Mobile cards (below md) --}}
    <div class="md:hidden divide-y divide-slate-100">
        @forelse($shipments as $shipment)
        <div class="p-4">
            <div class="flex items-start justify-between gap-3 mb-3">
                <span class="font-mono text-xs font-semibold text-slate-600 bg-slate-100 px-2 py-1 rounded-lg leading-snug">
                    {{ $shipment->tracking_number }}
                </span>
                <form method="POST" action="{{ route('shipments.updateStatus', $shipment) }}" class="flex-shrink-0">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()"
                            class="border border-slate-200 rounded-lg px-2 py-1.5 text-xs font-medium text-slate-700
                                   focus:outline-none focus:ring-2 focus:ring-violet-500 bg-white cursor-pointer">
                        @foreach($statuses as $s)
                            <option value="{{ $s }}" @selected($shipment->status === $s)>
                                {{ ucfirst(str_replace('_', ' ', $s)) }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <p class="font-semibold text-slate-800 text-sm">{{ $shipment->recipient_name }}</p>
            <p class="text-xs text-slate-400 mt-0.5 mb-3">{{ $shipment->recipient_city }}, {{ $shipment->recipient_country }}</p>

            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 mb-4">
                <span>{{ $shipment->carrier }}</span>
                <span class="font-bold text-slate-700">${{ number_format($shipment->cost, 2) }}</span>
                <span>{{ $shipment->estimated_delivery_date?->format('M d, Y') ?? 'No ETA' }}</span>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('shipments.edit', $shipment) }}"
                   class="flex-1 text-center py-2.5 bg-violet-50 text-violet-700 text-xs font-semibold rounded-xl hover:bg-violet-100 transition-colors">
                    Edit
                </a>
                <form method="POST" action="{{ route('shipments.destroy', $shipment) }}"
                      onsubmit="return confirm('Delete this shipment? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-5 py-2.5 bg-rose-50 text-rose-600 text-xs font-semibold rounded-xl hover:bg-rose-100 transition-colors">
                        Delete
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="px-6 py-16 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-slate-500 mb-1">
                @if(!empty($filters['search']) || !empty($filters['status']))
                    No shipments match your filters
                @else
                    No shipments yet
                @endif
            </p>
            @if(!empty($filters['search']) || !empty($filters['status']))
                <a href="{{ route('shipments.index') }}" class="text-sm text-violet-600 hover:text-violet-700 font-medium">Clear filters</a>
            @else
                <a href="{{ route('shipments.create') }}" class="text-sm text-violet-600 hover:text-violet-700 font-medium">Create your first shipment →</a>
            @endif
        </div>
        @endforelse
    </div>

    {{-- Desktop table (md and above) --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs font-semibold text-slate-400 uppercase tracking-widest border-b border-slate-100 bg-slate-50/60">
                    <th class="px-6 py-4 text-left">Tracking #</th>
                    <th class="px-6 py-4 text-left">Recipient</th>
                    <th class="px-6 py-4 text-left">Status</th>
                    <th class="px-6 py-4 text-left">Carrier</th>
                    <th class="px-6 py-4 text-right">Cost</th>
                    <th class="px-6 py-4 text-left">Est. Delivery</th>
                    <th class="px-6 py-4 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipments as $shipment)
                <tr class="border-b border-slate-50 hover:bg-violet-50/30 transition-colors group">
                    <td class="px-6 py-4">
                        <span class="font-mono text-xs font-semibold text-slate-600 bg-slate-100 px-2 py-1 rounded-lg">
                            {{ $shipment->tracking_number }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-semibold text-slate-800">{{ $shipment->recipient_name }}</div>
                        <div class="text-slate-400 text-xs mt-0.5">{{ $shipment->recipient_city }}, {{ $shipment->recipient_country }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('shipments.updateStatus', $shipment) }}">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-700
                                           focus:outline-none focus:ring-2 focus:ring-violet-500 bg-white cursor-pointer hover:border-slate-300 transition-colors">
                                @foreach($statuses as $s)
                                    <option value="{{ $s }}" @selected($shipment->status === $s)>
                                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-slate-500 font-medium">{{ $shipment->carrier }}</td>
                    <td class="px-6 py-4 text-right font-bold text-slate-800">
                        ${{ number_format($shipment->cost, 2) }}
                    </td>
                    <td class="px-6 py-4 text-slate-400 text-xs">
                        {{ $shipment->estimated_delivery_date?->format('M d, Y') ?? '—' }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('shipments.edit', $shipment) }}"
                               class="inline-flex items-center gap-1 px-3 py-1.5 bg-violet-50 text-violet-700 text-xs font-semibold rounded-lg hover:bg-violet-100 transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('shipments.destroy', $shipment) }}"
                                  onsubmit="return confirm('Delete this shipment? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-50 text-rose-600 text-xs font-semibold rounded-lg hover:bg-rose-100 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-500 mb-1">
                            @if(!empty($filters['search']) || !empty($filters['status']))
                                No shipments match your filters
                            @else
                                No shipments yet
                            @endif
                        </p>
                        @if(!empty($filters['search']) || !empty($filters['status']))
                            <a href="{{ route('shipments.index') }}" class="text-sm text-violet-600 hover:text-violet-700 font-medium">Clear filters</a>
                        @else
                            <a href="{{ route('shipments.create') }}" class="text-sm text-violet-600 hover:text-violet-700 font-medium">Create your first shipment →</a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($shipments->hasPages())
    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/30">
        {{ $shipments->links() }}
    </div>
    @endif
</div>

@endsection
