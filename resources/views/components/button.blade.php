@props(['href' => null, 'variant' => 'accent', 'type' => 'button'])

@php
    $base =
        'inline-flex items-center justify-center rounded-lg px-5 py-2.5 text-sm font-semibold transition hover:brightness-95 focus:outline-hidden focus:ring-2 focus:ring-offset-2';
    $styles = [
        'accent' => 'bg-accent text-ink focus:ring-accent',
        'brand' => 'bg-brand-dark text-white focus:ring-brand-dark',
        'outline' =>
            'border border-brand-dark text-brand-dark hover:bg-brand-dark hover:text-white focus:ring-brand-dark',
    ];
    $classes = $base . ' ' . ($styles[$variant] ?? $styles['accent']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
