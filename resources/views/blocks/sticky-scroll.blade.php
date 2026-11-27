@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;
    $itemsSize = count(\Osfermedrano\CmsBlocks\Support\Content::list($content, 'items'));
    $items = \Osfermedrano\CmsBlocks\Support\Content::list($content, 'items');
    
    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }
@endphp

<x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay">
    <section class="relative {{ $bgClass }} transition-colors duration-1000" x-data="{ active: 0 }">
        
        {{-- Section Header (Outside the Sticky Flow) --}}
        @if(($content['title'] ?? null))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12 text-center">
                <h2 class="text-4xl md:text-6xl lg:text-8xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tighter leading-none mb-4">
                    {{ $content['title'] }}
                </h2>
                <div class="h-2 w-24 bg-primary mx-auto rounded-full"></div>
            </div>
        @endif

        {{-- Height Provider & Detection --}}
        <div class="relative" style="height: {{ max(1, $itemsSize) * 80 }}vh;">
            {{-- Triggers --}}
            <div class="absolute inset-0 pointer-events-none">
                @foreach($items as $index => $item)
                    <div 
                        class="w-full"
                        style="height: 80vh;"
                        x-intersect:enter.margin.-40%.0px.-40%.0px="active = {{ $index }}"
                    ></div>
                @endforeach
            </div>

            {{-- Sticky Content --}}
            <div class="sticky top-0 h-screen flex items-center overflow-hidden">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                        
                        {{-- Text Content --}}
                        <div class="relative h-[300px] lg:h-[450px] flex items-center order-2 lg:order-1">
                            @foreach($items as $index => $item)
                                <div
                                    x-show="active === {{ $index }}"
                                    x-transition:enter="transition ease-out duration-700 delay-300"
                                    x-transition:enter-start="opacity-0 translate-y-12 scale-95"
                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave="transition ease-in duration-500 absolute inset-0 flex flex-col justify-center"
                                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave-end="opacity-0 -translate-y-12 scale-95"
                                    class="w-full text-center lg:text-left"
                                >
                                    <div class="inline-flex h-12 w-12 lg:h-14 lg:w-14 rounded-2xl bg-primary text-white items-center justify-center font-black italic mb-6 lg:mb-8 shadow-xl shadow-primary/20 ring-1 ring-white/20">
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                    <h3 class="text-3xl lg:text-6xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tight mb-4 lg:mb-8 leading-tight">
                                        {{ $item['title'] }}
                                    </h3>
                                    <p class="text-lg lg:text-2xl text-zinc-500 dark:text-zinc-400 font-medium italic leading-relaxed max-w-xl mx-auto lg:mx-0">
                                        {{ $item['body'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Visual Content --}}
                        <div class="relative h-[350px] lg:h-[650px] w-full order-1 lg:order-2">
                            <div class="h-full w-full rounded-[32px] lg:rounded-[80px] overflow-hidden shadow-2xl shadow-primary/25 ring-1 ring-black/5 bg-zinc-100 dark:bg-zinc-800">
                                <div x-ref="images" class="relative h-full w-full">
                                    @foreach($items as $index => $item)
                                        @php
                                            $imageSrc = $item['image'] ?? null;
                                            if ($imageSrc) {
                                                if (str_starts_with($imageSrc, 'http://') || str_starts_with($imageSrc, 'https://')) {
                                                    // Already absolute URL
                                                } elseif (str_starts_with($imageSrc, '/') || str_starts_with($imageSrc, 'images/')) {
                                                    $imageSrc = asset($imageSrc);
                                                } else {
                                                    $imageSrc = Storage::disk('public')->url($imageSrc);
                                                }
                                            }
                                            if (!$imageSrc) {
                                                $imageSrc = 'https://images.unsplash.com/photo-15' . (500000000000 + ($index * 1000000)) . '?auto=format&fit=crop&q=80&w=1200';
                                            }
                                        @endphp
                                        <div
                                            x-show="active === {{ $index }}"
                                            x-transition:enter="transition ease-out duration-1000"
                                            x-transition:enter-start="opacity-0 scale-125 rotate-3"
                                            x-transition:enter-end="opacity-100 scale-100 rotate-0"
                                            x-transition:leave="transition ease-in duration-800 absolute inset-0"
                                            x-transition:leave-start="opacity-100 scale-100 rotate-0"
                                            x-transition:leave-end="opacity-0 scale-90 -rotate-3"
                                            class="absolute inset-0 h-full w-full"
                                        >
                                            <img
                                                src="{{ $imageSrc }}"
                                                alt="{{ $item['title'] }}"
                                                class="h-full w-full object-cover"
                                                loading="lazy"
                                            >
                                            <div class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent"></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            {{-- Pills --}}
                            <div class="absolute -bottom-6 lg:-bottom-12 left-1/2 -translate-x-1/2 flex gap-3 p-1.5 lg:p-2 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-md rounded-full shadow-lg ring-1 ring-black/5">
                                @foreach($items as $index => $item)
                                    <div 
                                        class="h-1.5 lg:h-2 transition-all duration-700 rounded-full"
                                        :class="active === {{ $index }} ? 'w-8 lg:w-12 bg-primary' : 'w-1.5 lg:w-2 bg-zinc-400 dark:bg-zinc-600'"
                                    ></div>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</x-cms-blocks::animation-wrapper>
