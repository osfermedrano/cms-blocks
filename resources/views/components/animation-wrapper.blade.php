@props([
    'animation' => 'none',
    'delay'     => 0,
    'tag'       => 'div',
])

@php
    $hasAnimation = !in_array($animation, ['none', '', null]);

    // Estado inicial (oculto) — Alpine controla todo el ciclo, no CSS estático
    $hiddenClasses = match($animation) {
        'fade-in'    => 'opacity-0',
        'slide-up'   => 'opacity-0 translate-y-16',
        'slide-down' => 'opacity-0 -translate-y-16',
        'slide-left' => 'opacity-0 translate-x-20',
        'slide-right'=> 'opacity-0 -translate-x-20',
        'zoom-in'    => 'opacity-0 scale-90',
        default      => '',
    };
@endphp

@if($hasAnimation)
    <{{ $tag }}
        x-data="{ visible: false }"
        x-intersect.once="visible = true"
        :class="visible
            ? 'opacity-100 translate-y-0 translate-x-0 scale-100'
            : '{{ $hiddenClasses }}'"
        class="transition-all duration-1000 ease-out {{ $attributes->get('class') }}"
        style="transition-delay: {{ $delay }}ms; {{ $attributes->get('style', '') }}"
        {{ $attributes->except(['class', 'style', 'animation', 'delay', 'tag']) }}
    >
        {{ $slot }}
    </{{ $tag }}>
@else
    <{{ $tag }}
        class="{{ $attributes->get('class') }}"
        style="{{ $attributes->get('style', '') }}"
        {{ $attributes->except(['class', 'style', 'animation', 'delay', 'tag']) }}
    >
        {{ $slot }}
    </{{ $tag }}>
@endif
