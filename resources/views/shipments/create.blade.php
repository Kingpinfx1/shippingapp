@extends('layouts.admin')
@section('title', 'New Shipment')

@section('content')

<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('shipments.index') }}"
       class="w-9 h-9 rounded-xl border border-slate-200 flex items-center justify-center text-slate-400 hover:text-slate-600 hover:border-slate-300 transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">New Shipment</h1>
        <p class="text-sm text-slate-400 mt-0.5">Tracking number will be auto-generated on save</p>
    </div>
</div>

<form method="POST" action="{{ route('shipments.store') }}" class="space-y-5 max-w-5xl">
    @csrf

    @include('shipments._form', ['shipment' => null])

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="px-6 py-3 bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm shadow-violet-200">
            Create Shipment
        </button>
        <a href="{{ route('shipments.index') }}"
           class="px-6 py-3 text-slate-500 text-sm font-medium rounded-xl hover:bg-slate-100 transition-colors">
            Cancel
        </a>
    </div>
</form>

@endsection
