@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $bgClass = $settings['background'] ?? 'bg-zinc-50 dark:bg-zinc-900';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    $isInverted = $settings['is_inverted'] ?? false;
    $customBg   = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_text_color'] ?? null);

    $sectionStyle = $customBg   ? "background-color: {$customBg};" : "";
    $textStyle    = $customText ? "color: {$customText};"          : "";
@endphp

<section class="{{ $settings['padding'] ?? 'py-24 lg:py-28' }} {{ $bgClass }} overflow-hidden relative isolate border-b border-zinc-100 dark:border-zinc-800" style="{{ $sectionStyle }}">
    {{-- Decorative Background --}}
    <div class="absolute inset-0 opacity-10 pointer-events-none -z-10">
        <svg class="h-full w-full text-zinc-200 dark:text-zinc-800" viewBox="0 0 100 100" preserveAspectRatio="none">
            <defs><pattern id="page-header-grid" width="4" height="4" patternUnits="userSpaceOnUse"><path d="M 4 0 L 0 0 0 4" fill="none" stroke="currentColor" stroke-width="0.05"/></pattern></defs>
            <rect width="100" height="100" fill="url(#page-header-grid)"/>
        </svg>
    </div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 h-72 w-72 lg:h-96 lg:w-96 rounded-full bg-primary/10 blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay">
            <span class="inline-block h-1.5 w-14 bg-primary rounded-full mb-8 shadow-lg shadow-primary/20"></span>

            <h1 class="text-4xl lg:text-7xl font-black uppercase tracking-tighter italic leading-[0.95] {{ $isInverted ? 'text-white' : 'text-zinc-900 dark:text-white' }}" style="{{ $textStyle }}">
                {{ $content['title'] ?? '' }}
            </h1>

            @if(!empty($content['subtitle']))
                <p class="mt-6 text-base lg:text-xl max-w-2xl mx-auto font-medium leading-relaxed {{ $isInverted ? 'text-white/70' : 'text-zinc-500 dark:text-zinc-400' }}">
                    {{ $content['subtitle'] }}
                </p>
            @endif
        </x-cms-blocks::animation-wrapper>
    </div>
</section>
