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
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="text-center mb-20">
                <h2 class="text-3xl lg:text-7xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tighter mb-4">
                    {{ $content['title'] }}
                </h2>
            </x-cms-blocks::animation-wrapper>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            @foreach($items as $index => $item)
                @php
                    $isRecommended = $item['is_recommended'] ?? false;
                    $features = array_map('trim', explode(',', $item['features'] ?? ''));
                @endphp
                <x-cms-blocks::animation-wrapper
                    :animation="$animation"
                    :delay="$delay + ($index * 150)"
                    class="relative group {{ $isRecommended ? 'scale-105 z-10' : 'scale-100' }} rounded-[48px] p-10 transition-all duration-500"
                >
                    {{-- Glass Card --}}
                    <div class="absolute inset-0 bg-white/40 dark:bg-zinc-900/40 backdrop-blur-3xl border border-white/20 dark:border-zinc-800/40 rounded-[48px] shadow-2xl shadow-zinc-200/50 dark:shadow-none"></div>

                    @if($isRecommended)
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] font-black uppercase tracking-[0.3em] py-2 px-6 rounded-full shadow-lg shadow-primary/30 z-20">
                            Recomendado
                        </div>
                    @endif

                    <div class="relative z-10 h-full flex flex-col">
                        <div class="mb-10">
                            <span class="text-sm font-black uppercase tracking-widest text-primary/60 mb-2 block">
                                {{ $item['name'] }}
                            </span>
                            <div class="flex items-baseline gap-2">
                                <span class="text-5xl lg:text-7xl font-black text-zinc-900 dark:text-white tracking-tighter italic">
                                    {{ $item['price'] }}
                                </span>
                                <span class="text-zinc-400 font-medium italic">/mes</span>
                            </div>
                        </div>

                        <ul class="space-y-4 mb-12 flex-grow">
                            @foreach($features as $feature)
                                <li class="flex items-center gap-3 text-zinc-600 dark:text-zinc-400 font-medium italic">
                                    <div class="h-5 w-5 rounded-full bg-primary/10 dark:bg-primary/20 text-primary flex items-center justify-center shrink-0">
                                        <x-heroicon-o-check class="h-3 w-3" />
                                    </div>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        <a
                            href="#"
                            class="w-full text-center py-5 rounded-full {{ $isRecommended ? 'bg-primary text-white' : 'bg-zinc-900 dark:bg-white text-white dark:text-black' }} font-black uppercase tracking-[0.2em] text-sm shadow-xl {{ $isRecommended ? 'shadow-primary/30' : 'shadow-zinc-900/20' }} hover:-translate-y-1 transition-transform group-hover:scale-[1.02]"
                        >
                            Comenzar Ahora
                        </a>
                    </div>
                </x-cms-blocks::animation-wrapper>
            @endforeach
        </div>
    </div>
</section>
