@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    $isInverted = $settings['is_inverted'] ?? false;
    $customBg   = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_text_color'] ?? null);

    $sectionStyle = $customBg   ? "background-color: {$customBg};" : "";
    $textStyle    = $customText ? "color: {$customText};"          : "";

    $features = \Osfermedrano\CmsBlocks\Support\Content::list($content, 'features');
@endphp

<section class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden" style="{{ $sectionStyle }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (!empty($content['title']))
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="text-center mb-16">
                <h2 class="text-3xl lg:text-6xl font-black uppercase tracking-tighter italic {{ $isInverted ? 'text-white' : 'text-zinc-900' }}" style="{{ $textStyle }}">
                    {{ $content['title'] }}
                </h2>
                <div class="w-20 h-1.5 bg-primary rounded-full mx-auto mt-6"></div>
            </x-cms-blocks::animation-wrapper>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-{{ count($features) > 2 ? 3 : 2 }} gap-8 lg:gap-12">
            @foreach ($features as $index => $feature)
                <x-cms-blocks::animation-wrapper
                    :animation="$animation"
                    :delay="$delay + (($index + 1) * 100)"
                    class="group relative p-10 bg-zinc-50 dark:bg-zinc-800 rounded-[48px] border border-transparent hover:border-primary/20 hover:bg-white dark:hover:bg-zinc-900 transition-all duration-700 hover:shadow-2xl hover:shadow-primary/5"
                >
                    {{-- Icon Container --}}
                    <div class="w-20 h-20 bg-white dark:bg-zinc-700 rounded-3xl flex items-center justify-center mb-10 shadow-sm transition-all group-hover:scale-110 group-hover:bg-primary group-hover:shadow-2xl group-hover:shadow-primary/30 rotate-3 group-hover:rotate-0">
                        @if($feature['icon'] ?? null)
                            <x-dynamic-component :component="'heroicon-o-' . $feature['icon']" class="w-10 h-10 text-primary group-hover:text-white transition-colors" />
                        @else
                            <x-heroicon-o-sparkles class="w-10 h-10 text-primary group-hover:text-white transition-colors" />
                        @endif
                    </div>

                    <h3 class="text-2xl font-black text-zinc-900 dark:text-white uppercase tracking-tighter mb-6 italic group-hover:text-primary transition-colors">
                        {{ $feature['title'] }}
                    </h3>

                    <p class="text-zinc-500 dark:text-zinc-400 text-lg leading-relaxed italic font-medium">
                        {{ $feature['description'] }}
                    </p>

                    {{-- Corner decoration --}}
                    <div class="absolute bottom-6 right-6 group-hover:translate-y-0 transition-all opacity-0 translate-y-2 group-hover:opacity-100">
                        <x-heroicon-o-plus class="h-6 w-6 text-primary/30" />
                    </div>
                </x-cms-blocks::animation-wrapper>
            @endforeach
        </div>
    </div>
</section>
