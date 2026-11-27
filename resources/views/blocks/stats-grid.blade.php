@props(['content', 'settings'])

@php
    $animation    = $settings['animation'] ?? 'fade-in';
    $delay        = $settings['delay'] ?? 0;
    $isInverted   = $settings['is_inverted'] ?? false;
    $customBg     = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText   = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_text_color'] ?? null);

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    $sectionStyle = $customBg   ? "background-color: {$customBg};" : "";
    $textStyle    = $customText ? "color: {$customText};"          : "";

    $stats = \Osfermedrano\CmsBlocks\Support\Content::list($content, 'stats');
@endphp

<section class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden" style="{{ $sectionStyle }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (!empty($content['title']))
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter italic {{ $isInverted ? 'text-white' : 'text-zinc-900' }}" style="{{ $textStyle }}">
                    {{ $content['title'] }}
                </h2>
                <div class="w-24 h-1.5 bg-primary rounded-full mx-auto mt-6 shadow-xl shadow-primary/20"></div>
            </x-cms-blocks::animation-wrapper>
        @endif

        <div class="grid grid-cols-2 lg:grid-cols-{{ min(count($stats), 4) }} gap-6 sm:gap-10">
            @foreach ($stats as $index => $stat)
                <x-cms-blocks::animation-wrapper
                    :animation="$animation"
                    :delay="$delay + ($index * 100)"
                    class="p-10 bg-white dark:bg-zinc-800 rounded-[40px] border border-zinc-100 dark:border-zinc-700 group hover:border-primary/30 transition-all duration-500 hover:shadow-2xl hover:shadow-primary/5 hover:-translate-y-2 text-center relative overflow-hidden"
                >
                    {{-- Decorative pattern --}}
                    <div class="absolute -top-10 -right-10 h-32 w-32 bg-primary/5 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity"></div>

                    <div class="w-20 h-20 bg-zinc-50 dark:bg-zinc-700/50 rounded-3xl flex items-center justify-center mx-auto mb-8 group-hover:bg-primary transition-colors duration-500 shadow-sm group-hover:shadow-xl group-hover:shadow-primary/30">
                        @if($stat['icon'] ?? null)
                            <x-dynamic-component :component="'heroicon-o-' . $stat['icon']" class="w-10 h-10 text-primary group-hover:text-white transition-colors" />
                        @else
                            <x-heroicon-o-sparkles class="w-10 h-10 text-primary group-hover:text-white transition-colors" />
                        @endif
                    </div>

                    <p class="text-5xl md:text-6xl font-black text-zinc-900 dark:text-white group-hover:text-primary transition-colors tracking-tighter italic leading-none">
                        {{ $stat['value'] }}
                    </p>

                    <p class="text-[10px] font-black text-zinc-400 group-hover:text-primary/70 uppercase tracking-[.3em] mt-6 transition-colors italic">
                        {{ $stat['label'] }}
                    </p>
                </x-cms-blocks::animation-wrapper>
            @endforeach
        </div>
    </div>
</section>
