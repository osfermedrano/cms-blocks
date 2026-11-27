@props(['content', 'settings'])

@php
    $items = $content['items'] ?? [];
    $bgClass = $settings['background'] ?? 'bg-white';
@endphp

@if(!empty($items))
<section class="{{ $settings['padding'] ?? 'py-12' }} {{ $bgClass }} overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($content['title'] ?? null)
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-black text-primary dark:text-primary tracking-tighter uppercase italic">
                    {{ $content['title'] }}
                </h2>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 justify-center">
            @foreach($items as $item)
                @php
                    $title = $item['title'] ?? '';
                    $link = $item['link'] ?? '#';
                    $icon = $item['icon'] ?? 'link';
                    $image = $item['image'] ?? null;
                @endphp
                <a {!! \Osfermedrano\CmsBlocks\Support\SafeUrl::attributes($link) !!} class="flex items-center gap-4 px-6 py-4 rounded-[20px] bg-primary/10 dark:bg-primary/20 text-primary dark:text-primary border border-primary/10 dark:border-primary/30 hover:bg-primary hover:text-white hover:border-primary hover:-translate-y-1 hover:shadow-lg transition-all duration-300 group">
                    <div class="h-10 w-10 rounded-xl bg-white dark:bg-zinc-800 text-primary dark:text-primary flex items-center justify-center shrink-0 shadow-sm group-hover:bg-white/20 group-hover:text-white transition-colors duration-300">
                        @if($image)
                            <img src="{{ str_starts_with($image, 'http') ? $image : Storage::disk('public')->url($image) }}" class="h-6 w-6 object-contain rounded-full" alt="{{ $title }}">
                        @else
                            <x-dynamic-component :component="'heroicon-o-' . $icon" class="h-5 w-5 transition-transform group-hover:scale-110" />
                        @endif
                    </div>
                    <span class="text-xs font-black uppercase tracking-wider">
                        {{ $title }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
