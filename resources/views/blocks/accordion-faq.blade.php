@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $rawItems = $content['items'] ?? $content['faqs'] ?? [];
    $items = is_array($rawItems) ? $rawItems : json_decode($rawItems, true) ?? [];

    $bgClass = $settings['background'] ?? 'bg-zinc-50';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }
@endphp

<section
    class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden"
    x-data="{ active: null }"
>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($content['title'] ?? null)
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tighter">
                    {{ $content['title'] }}
                </h2>
            </x-cms-blocks::animation-wrapper>
        @endif

        <div class="space-y-4">
            @foreach($items as $index => $item)
                <x-cms-blocks::animation-wrapper
                    :animation="$animation"
                    :delay="$delay + ($index * 80)"
                    class="group bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-100 dark:border-zinc-800 shadow-sm overflow-hidden"
                >
                    <button
                        @click="active = active === {{ $index }} ? null : {{ $index }}"
                        class="w-full text-left px-8 py-6 flex items-center justify-between gap-4 outline-hidden"
                    >
                        <span class="text-lg font-bold text-zinc-900 dark:text-white group-hover:text-primary transition-colors italic">
                            {{ $item['question'] }}
                        </span>
                        <div
                            class="h-8 w-8 rounded-full bg-zinc-50 dark:bg-zinc-800 flex items-center justify-center text-zinc-500 group-hover:bg-primary group-hover:text-white transition-all transform"
                            :class="active === {{ $index }} ? 'rotate-180' : ''"
                        >
                            <x-heroicon-o-chevron-down class="h-4 w-4" />
                        </div>
                    </button>

                    <div
                        x-show="active === {{ $index }}"
                        x-collapse
                        x-cloak
                    >
                        <div class="px-8 pb-8 text-zinc-500 dark:text-zinc-400 leading-relaxed font-medium">
                            {!! \Osfermedrano\CmsBlocks\Support\SafeHtml::clean($item['answer']) !!}
                        </div>
                    </div>
                </x-cms-blocks::animation-wrapper>
            @endforeach
        </div>
    </div>
</section>
