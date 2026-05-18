@php
$config = [
    'pending'    => ['dot' => 'bg-amber-400',   'text' => 'text-amber-700',   'bg' => 'bg-amber-50',   'label' => 'Pending'],
    'in_transit' => ['dot' => 'bg-violet-500',  'text' => 'text-violet-700',  'bg' => 'bg-violet-50',  'label' => 'In Transit'],
    'delivered'  => ['dot' => 'bg-emerald-500', 'text' => 'text-emerald-700', 'bg' => 'bg-emerald-50', 'label' => 'Delivered'],
    'cancelled'  => ['dot' => 'bg-rose-400',    'text' => 'text-rose-700',    'bg' => 'bg-rose-50',    'label' => 'Cancelled'],
];
$c = $config[$status] ?? ['dot' => 'bg-slate-400', 'text' => 'text-slate-600', 'bg' => 'bg-slate-100', 'label' => ucfirst((string) $status)];
@endphp
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $c['bg'] }} {{ $c['text'] }}">
    <span class="w-1.5 h-1.5 rounded-full {{ $c['dot'] }}"></span>
    {{ $c['label'] }}
</span>
