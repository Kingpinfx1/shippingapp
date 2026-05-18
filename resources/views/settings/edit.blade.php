@extends('layouts.admin')
@section('title', 'Settings')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Settings</h1>
    <p class="text-sm text-slate-400 mt-1">Manage your application settings</p>
</div>

<form method="POST" action="{{ route('settings.update') }}" class="max-w-xl space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/40">
            <h2 class="text-sm font-semibold text-slate-800">Branding</h2>
        </div>
        <div class="p-6 space-y-5">

            <div>
                <label for="app_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">
                    App Name <span class="text-rose-400">*</span>
                </label>
                <input type="text" id="app_name" name="app_name"
                       value="{{ old('app_name', $appName) }}"
                       maxlength="80"
                       placeholder="e.g. ShipAdmin"
                       class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400
                              focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all
                              @error('app_name') border-rose-400 @enderror">
                @error('app_name')
                    <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-xs text-slate-400">Shown in the browser tab, sidebar, and public tracking page.</p>
            </div>

        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit"
                class="px-6 py-2.5 bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm shadow-violet-200">
            Save Settings
        </button>
    </div>
</form>

@endsection
