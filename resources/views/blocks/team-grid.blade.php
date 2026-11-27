@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $members = \Osfermedrano\CmsBlocks\Support\Content::list($content, 'members');

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }
@endphp

<section class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden" x-data="{ activeModal: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        @if (!empty($content['title']))
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="text-center mb-14 px-4">
                <span class="text-primary text-[10px] font-black uppercase tracking-[0.4em] mb-4 opacity-70 italic inline-block">
                    {{ $content['subtitle'] ?? 'Talento Humano' }}
                </span>
                <h2 class="text-3xl lg:text-5xl font-black text-zinc-900 dark:text-white uppercase tracking-tighter italic leading-none">
                    {{ $content['title'] }}
                </h2>
                <div class="w-14 h-1.5 bg-primary rounded-full mx-auto mt-5 shadow-xl shadow-primary/20"></div>
            </x-cms-blocks::animation-wrapper>
        @endif

        {{-- Grid: left-to-right, top-to-bottom order (no centered floating cards) --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($members as $index => $m)
                @php
                    $img = !empty($m['image']) ? Storage::disk('public')->url($m['image']) : 'https://ui-avatars.com/api/?name='.urlencode($m['name']).'&background=random&size=200';
                @endphp
                <x-cms-blocks::animation-wrapper
                    tag="button"
                    :animation="$animation"
                    :delay="$delay + ($index * 100)"
                    @click="activeModal = 'member-{{ $index }}'"
                    class="group relative rounded-[28px] overflow-hidden aspect-4/5 w-full shadow-sm hover:shadow-xl hover:shadow-primary/20 transition-all duration-500 text-left hover:-translate-y-1 isolate ring-1 ring-zinc-950/5 dark:ring-white/10"
                >
                    {{-- Portrait --}}
                    <img src="{{ $img }}" alt="{{ $m['name'] }}" class="absolute inset-0 w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-500">

                    {{-- "Ver perfil" reveal pill --}}
                    <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 translate-y-1 group-hover:translate-y-0 transition-all duration-500">
                        <div class="h-8 w-8 rounded-xl bg-white flex items-center justify-center shadow-lg">
                            <x-heroicon-o-plus class="h-4 w-4 text-primary" />
                        </div>
                    </div>

                    {{-- Frosted glass panel instead of a dark gradient — keeps the photo bright --}}
                    <div class="absolute bottom-0 left-0 right-0 p-4 bg-white/85 dark:bg-zinc-900/85 backdrop-blur-md border-t border-white/40 dark:border-white/5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-primary text-white text-[8px] font-black uppercase tracking-[0.2em] mb-2.5 shadow-lg shadow-primary/30">
                            {{ $m['role'] }}
                        </span>
                        <h3 class="text-sm font-black text-zinc-900 dark:text-white uppercase italic tracking-tight leading-tight line-clamp-3 min-h-[3.75em]">
                            {{ $m['name'] }}
                        </h3>
                    </div>
                </x-cms-blocks::animation-wrapper>
            @endforeach
        </div>
    </div>

    {{-- Modals --}}
    <div x-show="activeModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/85 backdrop-blur-md"
         x-cloak
         @keydown.escape.window="activeModal = null">

        @foreach ($members as $index => $m)
            @php
                $img = !empty($m['image']) ? Storage::disk('public')->url($m['image']) : 'https://ui-avatars.com/api/?name='.urlencode($m['name']).'&background=random&size=300';
            @endphp
            <div
                x-show="activeModal === 'member-{{ $index }}'"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                class="bg-white dark:bg-zinc-900 rounded-[36px] shadow-2xl w-full max-w-sm max-h-[85vh] overflow-y-auto relative border border-white/10"
                @click.away="activeModal = null"
            >
                <button @click="activeModal = null" class="absolute top-5 right-5 z-20 h-9 w-9 rounded-full bg-white/90 dark:bg-zinc-800/90 backdrop-blur-sm flex items-center justify-center text-zinc-500 hover:text-white hover:bg-primary transition-all shadow-lg">
                    <x-heroicon-o-x-mark class="h-4 w-4" />
                </button>

                {{-- Media banner --}}
                <div class="relative h-40">
                    <img src="{{ $img }}" alt="{{ $m['name'] }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/10 to-transparent"></div>
                    <div class="absolute bottom-4 left-6 right-6">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary text-white text-[9px] font-black uppercase tracking-[0.2em] shadow-lg">
                            <x-heroicon-o-briefcase class="h-3 w-3" />
                            {{ $m['role'] }}
                        </span>
                    </div>
                </div>

                {{-- Info --}}
                <div class="p-6 pt-5">
                    <h2 class="text-xl font-black text-zinc-900 dark:text-white uppercase tracking-tighter italic leading-tight mb-4">
                        {{ $m['name'] }}
                    </h2>

                    <div class="prose prose-sm prose-zinc dark:prose-invert text-zinc-500 dark:text-zinc-400 font-medium leading-relaxed mb-6">
                        {!! \Osfermedrano\CmsBlocks\Support\SafeHtml::clean($m['bio']) !!}
                    </div>

                    <div class="flex items-center gap-3 border-t border-zinc-100 dark:border-zinc-800 pt-5">
                        <div class="h-8 w-8 rounded-lg bg-primary/10 flex items-center justify-center shrink-0">
                            <x-heroicon-o-calendar-days class="h-4 w-4 text-primary" />
                        </div>
                        <span class="text-[9px] font-black uppercase tracking-widest text-zinc-400 italic">Mandato Vigente</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
