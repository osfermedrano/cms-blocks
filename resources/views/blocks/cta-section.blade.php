@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $bgClass = $settings['background'] ?? 'bg-zinc-50';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    $isInverted = $settings['is_inverted'] ?? false;
    $customBg   = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_text_color'] ?? null);

    $sectionStyle = $customBg   ? "background-color: {$customBg};" : "";
    $textStyle    = $customText ? "color: {$customText};"          : "";
@endphp

<section class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} relative overflow-hidden" style="{{ $sectionStyle }}">
    {{-- Decorative backgrounds --}}
    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[800px] h-[800px] bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/4 w-[600px] h-[600px] bg-primary/10 rounded-full blur-3xl pointer-events-none opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <x-cms-blocks::animation-wrapper
            :animation="$animation"
            :delay="$delay"
            class="bg-zinc-900 rounded-[48px] p-12 lg:p-24 text-center space-y-10 relative overflow-hidden shadow-2xl shadow-zinc-950/20 group"
        >
            {{-- Internal Gradient Overlay --}}
            <div class="absolute inset-0 bg-linear-to-br from-primary/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>

            <div class="relative z-10 max-w-3xl mx-auto space-y-8">
                @if(!empty($content['title']))
                    <h2 class="text-4xl lg:text-7xl font-black text-white uppercase italic tracking-tighter leading-none">
                        {{ $content['title'] }}
                    </h2>
                @endif

                @if(!empty($content['subtitle']))
                    <p class="text-zinc-400 text-lg lg:text-2xl font-medium italic leading-relaxed">
                        {{ $content['subtitle'] }}
                    </p>
                @endif

                @if(!empty($content['cta_text']) && !empty($content['cta_link']))
                    <div class="pt-8 flex flex-col sm:flex-row items-center justify-center gap-6">
                        <a {!! \Osfermedrano\CmsBlocks\Support\SafeUrl::attributes($content['cta_link']) !!}
                           class="px-16 py-6 bg-primary text-white text-xs lg:text-sm font-black uppercase tracking-[0.2em] rounded-full shadow-2xl shadow-primary/40 hover:-translate-y-1 transition-all active:scale-95 group/btn flex items-center gap-4"
                        >
                            {{ $content['cta_text'] }}
                            <x-heroicon-o-arrow-long-right class="h-6 w-6 transition-transform group-hover/btn:translate-x-2" />
                        </a>
                    </div>
                @endif
            </div>

            {{-- Floating shapes --}}
            <div class="absolute -bottom-10 -right-10 h-32 w-32 border-4 border-zinc-700/30 rounded-full group-hover:scale-150 transition-transform duration-1000"></div>
            <div class="absolute top-10 left-10 h-12 w-12 bg-primary/20 rounded-xl rotate-12 group-hover:rotate-45 transition-transform duration-1000"></div>
        </x-cms-blocks::animation-wrapper>
    </div>
</section>
