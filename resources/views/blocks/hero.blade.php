@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $image = $content['image'] ?? null;
    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    $isInverted     = $settings['is_inverted'] ?? false;
    if ($image) {
        $isInverted = true;
    }

    $customBg       = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText     = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_text_color'] ?? null);
    $customSubtitle = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_subtitle_color'] ?? null);

    $sectionStyle   = $customBg       ? "background-color: {$customBg};"       : "";
    if ($image) {
        $sectionStyle .= " background-image: url('" . asset($image) . "'); background-size: cover; background-position: center;";
    }
    $titleStyle     = $customText     ? "color: {$customText};"                 : "";
    $subtitleStyle  = $customSubtitle ? "color: {$customSubtitle};"             : "";

    $titleClass    = $customText     ? "" : ($isInverted ? 'text-white drop-shadow-md'    : 'text-zinc-900');
    $subtitleClass = $customSubtitle ? "" : ($isInverted ? 'text-white/80 drop-shadow-sm' : 'text-zinc-500');
@endphp

<section class="{{ $settings['padding'] ?? 'py-32' }} {{ $bgClass }} overflow-hidden relative isolate" style="{{ $sectionStyle }}">
    @if ($image)
        <div class="absolute inset-0 bg-black/40 pointer-events-none -z-10"></div>
    @endif

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">

        <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay">
            <h1 class="text-4xl lg:text-8xl font-black mb-10 tracking-tighter leading-[0.95] uppercase italic {{ $titleClass }}" style="{{ $titleStyle }}">
                {{ ($content['title'] ?? null) ?: 'Registrando el Cambio Social' }}
            </h1>

            @if(($content['subtitle'] ?? null))
                <p class="text-xl lg:text-2xl max-w-4xl mx-auto mb-16 leading-relaxed font-medium italic {{ $subtitleClass }}" style="{{ $subtitleStyle }}">
                    {{ $content['subtitle'] }}
                </p>
            @endif

            @if($content['cta_text'] ?? null)
                <div class="flex items-center justify-center gap-6">
                    <a {!! \Osfermedrano\CmsBlocks\Support\SafeUrl::attributes($content['cta_link'] ?? '#') !!} class="px-10! py-6! rounded-full! bg-primary text-white text-lg! font-black uppercase tracking-[0.3em] shadow-2xl shadow-primary/40 hover:shadow-primary/60 hover:-translate-y-1 transition-all active:scale-95">
                        {{ $content['cta_text'] }}
                    </a>
                </div>
            @endif
        </x-cms-blocks::animation-wrapper>

    </div>

    {{-- Decorative Background (Dynamic Grid) --}}
    @if (!$image)
    <div class="absolute inset-0 opacity-10 pointer-events-none -z-10">
        <svg class="h-full w-full text-zinc-200 dark:text-zinc-800" viewBox="0 0 100 100" preserveAspectRatio="none">
            <defs><pattern id="hero-grid-pattern" width="4" height="4" patternUnits="userSpaceOnUse"><path d="M 4 0 L 0 0 0 4" fill="none" stroke="currentColor" stroke-width="0.05"/></pattern></defs>
            <rect width="100" height="100" fill="url(#hero-grid-pattern)"/>
        </svg>
    </div>
    @endif
</section>
