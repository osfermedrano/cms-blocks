@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $items = \Osfermedrano\CmsBlocks\Support\Content::list($content, 'items');

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }
@endphp

<section
    class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden"
    x-data="{ shown: false }"
    x-intersect="shown = true"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($content['title'] ?? null)
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="text-center mb-16">
                <h2 class="text-3xl lg:text-6xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tighter mb-4">
                    {{ $content['title'] }}
                </h2>
                @if($content['subtitle'] ?? null)
                    <p class="text-lg text-zinc-500 font-medium italic">{{ $content['subtitle'] }}</p>
                @endif
            </x-cms-blocks::animation-wrapper>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 auto-rows-[200px]">
            @foreach($items as $index => $item)
                @php
                    $size = $item['size'] ?? 'small';
                    $colSpan = $size === 'large' ? 'md:col-span-2 md:row-span-2' : 'md:col-span-1 md:row-span-1';
                    if ($size === 'wide') $colSpan = 'md:col-span-2 md:row-span-1';
                @endphp
                <x-cms-blocks::animation-wrapper
                    :animation="$animation"
                    :delay="$delay + ($index * 100)"
                    class="{{ $colSpan }} group relative bg-white dark:bg-zinc-900 rounded-[32px] p-8 border border-zinc-100 dark:border-zinc-800 shadow-sm hover:shadow-2xl hover:shadow-primary/10 transition-all duration-500"
                >
                    <div class="absolute inset-0 bg-linear-to-br from-primary/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity rounded-[32px]"></div>

                    <div class="relative z-10 h-full flex flex-col justify-between">
                        <div>
                            @if($item['icon'] ?? null)
                                <div class="h-12 w-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
                                    <x-dynamic-component :component="'heroicon-o-' . $item['icon']" class="h-6 w-6" />
                                </div>
                            @endif
                            <h3 class="text-xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tight mb-2">
                                {{ $item['title'] }}
                            </h3>
                            <p class="text-zinc-500 dark:text-zinc-400 text-sm leading-relaxed">
                                {{ $item['description'] ?? '' }}
                            </p>
                        </div>
                    </div>
                </x-cms-blocks::animation-wrapper>
            @endforeach
        </div>
    </div>
</section>
