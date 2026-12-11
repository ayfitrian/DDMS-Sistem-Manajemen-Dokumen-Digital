@props(['status'])

@php
    $resolved = $status instanceof \App\Enums\DocumentStatus
        ? $status
        : \App\Enums\DocumentStatus::tryFrom((string) $status);
@endphp

@if($resolved)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border ' . $resolved->badgeClasses()]) }}>
        {{ $resolved->label() }}
    </span>
@endif
