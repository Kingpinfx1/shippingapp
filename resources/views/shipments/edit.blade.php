@extends('layouts.admin')
@section('title', 'Edit Shipment')

@section('content')

<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('shipments.index') }}"
       class="w-9 h-9 rounded-xl border border-slate-200 flex items-center justify-center text-slate-400 hover:text-slate-600 hover:border-slate-300 transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Shipment</h1>
        <p class="text-xs font-mono text-slate-400 mt-0.5 bg-slate-100 px-2 py-0.5 rounded-lg inline-block">
            {{ $shipment->tracking_number }}
        </p>
    </div>
</div>

<form method="POST" action="{{ route('shipments.update', $shipment) }}" class="space-y-5 max-w-5xl">
    @csrf
    @method('PUT')

    @include('shipments._form', ['shipment' => $shipment])

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="px-6 py-3 bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm shadow-violet-200">
            Save Changes
        </button>
        <a href="{{ route('shipments.index') }}"
           class="px-6 py-3 text-slate-500 text-sm font-medium rounded-xl hover:bg-slate-100 transition-colors">
            Cancel
        </a>
    </div>
</form>


{{-- Event Log --}}
<div class="max-w-5xl mt-8">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/40 flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-lg bg-violet-50 flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h2 class="text-sm font-semibold text-slate-800">Event Log</h2>
        </div>

        {{-- Add Event Form --}}
        <div class="p-6 border-b border-slate-100">
            <form method="POST" action="{{ route('shipments.events.store', $shipment) }}">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-1">
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">
                            Event <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               placeholder="e.g. Package picked up"
                               class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400
                                      focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all
                                      @error('title') border-rose-400 @enderror">
                        @error('title') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">
                            Location
                        </label>
                        <input type="text" name="location" value="{{ old('location') }}"
                               placeholder="e.g. Chicago, IL"
                               class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400
                                      focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">
                            Date & Time <span class="text-rose-400">*</span>
                        </label>
                        <input type="datetime-local" name="occurred_at"
                               value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}"
                               class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800
                                      focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all
                                      @error('occurred_at') border-rose-400 @enderror">
                        @error('occurred_at') <p class="mt-1 text-xs text-rose-500">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit"
                            class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-xs font-semibold rounded-xl transition-colors shadow-sm shadow-violet-200">
                        Log Event
                    </button>
                </div>
            </form>
        </div>

        {{-- Event List --}}
        <div class="divide-y divide-slate-50">
            @forelse($shipment->events as $event)
            <div class="px-6 py-4 flex items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-2 h-2 rounded-full bg-violet-500 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $event->title }}</p>
                        @if($event->location)
                            <p class="text-xs text-slate-400 mt-0.5">{{ $event->location }}</p>
                        @endif
                        <p class="text-xs text-slate-400 mt-0.5">{{ $event->occurred_at->format('M d, Y · g:i A') }}</p>
                    </div>
                </div>
                <form method="POST"
                      action="{{ route('shipments.events.destroy', [$shipment, $event]) }}"
                      onsubmit="return confirm('Remove this event?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-3 py-1.5 text-xs font-medium text-rose-500 hover:bg-rose-50 rounded-lg transition-colors flex-shrink-0">
                        Remove
                    </button>
                </form>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-sm text-slate-400">
                No events logged yet. Add the first one above.
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
