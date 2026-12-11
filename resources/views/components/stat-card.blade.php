@props(['label', 'value', 'hint' => null, 'accent' => 'navy'])

@php
    $accentStyles = match($accent) {
        'teal', 'red' => 'border-l-[#B91C1C]',
        'blue' => 'border-l-sky-600',
        'green' => 'border-l-emerald-600',
        'amber' => 'border-l-amber-500',
        'slate' => 'border-l-slate-400',
        default => 'border-l-[#7F1D1D]',
    };
@endphp

<div class="bg-white rounded-xl border border-slate-200 border-l-4 {{ $accentStyles }} p-5 shadow-xs">
    <p class="text-xs font-medium uppercase tracking-wider text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-2xl font-bold text-[#7F1D1D] tabular-nums">{{ $value }}</p>
    @if($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
