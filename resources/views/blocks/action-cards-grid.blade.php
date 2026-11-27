@props(['content', 'settings'])

@php
    $items = $content['items'] ?? [];
    $bgClass = $settings['background'] ?? 'bg-white';
@endphp

@if(!empty($items))
<section class="{{ $settings['padding'] ?? 'py-12' }} {{ $bgClass }} overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($content['title'] ?? null)
            <div class="mb-12">
                <h2 class="text-3xl font-black text-primary dark:text-primary tracking-tighter uppercase italic">
                    {{ $content['title'] }}
                </h2>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $item)
                @php
                    $title = $item['title'] ?? '';
                    $link = $item['link'] ?? '#';
                    $desc = $item['desc'] ?? '';
                    $icon = $item['icon'] ?? 'arrow-top-right-on-square';
                @endphp
                <a {!! \Osfermedrano\CmsBlocks\Support\SafeUrl::attributes($link) !!} class="group block p-6 bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-150 hover:border-primary/50 shadow-sm hover:shadow-xl transition-all duration-300 relative overflow-hidden">
                    {{-- Decorative top border on hover --}}
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-primary transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-300"></div>

                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-full bg-primary/10 dark:bg-primary/20 text-primary dark:text-primary flex items-center justify-center shrink-0 group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                            <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5" />
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-black uppercase tracking-wider text-zinc-900 dark:text-white group-hover:text-primary transition-colors duration-300 mb-1">
                                {{ $title }}
                            </h3>
                            @if($desc)
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 font-medium leading-relaxed italic">
                                    {{ $desc }}
                                </p>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
