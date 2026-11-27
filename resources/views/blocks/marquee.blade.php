@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    // Ítems del contenido del bloque: [{name, logo, url}]. Para listar sponsors desde la base,
    // el proyecto sobrescribe este bloque con su propia vista.
    $items = collect(\Osfermedrano\CmsBlocks\Support\Content::list($content, 'items'))
        ->map(fn ($i) => (object) ['name' => $i['name'] ?? '', 'logo_path' => $i['logo'] ?? '', 'url' => $i['url'] ?? '']);
    $logoUrl = fn (string $path) => str_starts_with($path, 'http') ? $path : \Illuminate\Support\Facades\Storage::disk('public')->url($path);
@endphp

<section class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden">
    {{-- Header --}}
    <div class="max-w-7xl mx-auto px-4 mb-16 text-center">
        @if($content['title'] ?? null)
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="text-center mb-16">
                <h2 class="text-3xl lg:text-5xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tighter mb-4">{{ $content['title'] }}</h2>
                @if($content['subtitle'] ?? null)
                    <p class="text-zinc-500 font-medium italic">{{ $content['subtitle'] }}</p>
                @endif
            </x-cms-blocks::animation-wrapper>
        @endif
    </div>

    {{-- Marquee Container --}}
    <div class="relative py-12 flex overflow-x-hidden group/marquee">
        <div class="animate-marquee whitespace-nowrap flex items-center gap-24 lg:gap-40 px-12">
            {{-- Loop the items multiple times for an infinite effect --}}
            @foreach ($items->concat($items)->concat($items)->concat($items) as $item)
                @php
                    $hasUrl = !empty($item->url);
                    $tag = $hasUrl ? 'a' : 'div';
                @endphp

                <{{ $tag }}
                    @if ($hasUrl)
                        {!! \Osfermedrano\CmsBlocks\Support\SafeUrl::attributes($item->url) !!}
                    @endif
                    class="flex flex-col items-center gap-5 transition-all duration-700 group hover:scale-110 active:scale-95 px-4"
                >
                    <div class="relative">
                        @if ($item->logo_path)
                            <img src="{{ $logoUrl($item->logo_path) }}"
                                 alt="{{ $item->name }}"
                                 class="h-10 lg:h-14 w-auto object-contain grayscale opacity-60 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-700 filter drop-shadow-sm group-hover:drop-shadow-xl"
                            >
                        @else
                            <div class="px-6 py-2 border-b-2 border-zinc-100 group-hover:border-primary transition-all duration-500">
                                <span class="text-xl lg:text-2xl font-black text-zinc-300 group-hover:text-primary uppercase tracking-tighter transition-colors duration-500 italic">
                                    {{ $item->name }}
                                </span>
                            </div>
                        @endif

                        @if ($hasUrl)
                            <div class="absolute -top-4 -right-4 w-5 h-5 bg-primary rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500 shadow-xl shadow-primary/30">
                                <x-heroicon-o-arrow-up-right class="w-3 h-3 text-white" />
                            </div>
                        @endif
                    </div>
                </{{ $tag }}>
            @endforeach
        </div>
    </div>
</section>

<style>
    @keyframes marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-25%); }
    }

    .animate-marquee {
        animation: marquee 60s linear infinite;
    }

    .group\/marquee:hover .animate-marquee {
        animation-play-state: paused;
    }
</style>
