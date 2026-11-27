@props(['content', 'settings'])

@php
    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10';
    }
@endphp

{{-- Doesn't occupy layout space — fixed overlay that opens itself shortly after the page loads. --}}
<div
    x-data="{ open: false }"
    x-init="setTimeout(() => open = true, 600)"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
>
    <div
        x-show="open"
        x-transition:enter="transition-opacity ease-out duration-500"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="absolute inset-0 bg-zinc-950/70 backdrop-blur-sm"
    ></div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
        class="relative w-full max-w-lg {{ $bgClass }} rounded-[40px] shadow-2xl overflow-hidden"
        @click.outside="open = false"
    >
        <button @click="open = false" class="absolute top-5 right-5 z-10 h-10 w-10 rounded-full bg-white/90 dark:bg-zinc-900/90 backdrop-blur-sm flex items-center justify-center text-zinc-900 dark:text-white shadow-lg hover:scale-110 hover:bg-primary hover:text-white active:scale-95 transition-all">
            <x-heroicon-o-x-mark class="h-5 w-5" />
        </button>

        @if($content['image'] ?? null)
            <div class="h-56 w-full overflow-hidden">
                <img
                    src="{{ str_starts_with($content['image'], 'http') ? $content['image'] : Storage::disk('public')->url($content['image']) }}"
                    class="h-full w-full object-cover"
                    alt="{{ $content['title'] ?? '' }}"
                >
            </div>
        @endif

        <div class="p-10 text-center">
            @if($content['title'] ?? null)
                <h3 class="text-3xl font-black text-zinc-900 dark:text-white tracking-tighter uppercase italic mb-4">
                    {{ $content['title'] }}
                </h3>
            @endif

            @if($content['body'] ?? null)
                <p class="text-zinc-500 dark:text-zinc-400 font-medium leading-relaxed mb-8">
                    {{ $content['body'] }}
                </p>
            @endif

            @if($content['cta_text'] ?? null)
                <a
                    {!! \Osfermedrano\CmsBlocks\Support\SafeUrl::attributes($content['cta_link'] ?: '#') !!}
                    wire:navigate
                    class="inline-flex items-center justify-center px-10 py-4 rounded-full bg-primary text-white text-xs font-black uppercase tracking-[0.2em] shadow-xl shadow-primary/30 hover:-translate-y-1 transition-all active:scale-95"
                >
                    {{ $content['cta_text'] }}
                </a>
            @endif
        </div>
    </div>
</div>
