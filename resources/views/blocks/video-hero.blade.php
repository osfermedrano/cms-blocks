@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $videoUrl  = $content['video_url'] ?? '';
    $videoType = $content['video_type'] ?? 'local';
@endphp

<section class="relative min-h-[80vh] flex items-center justify-center overflow-hidden bg-zinc-950">
    {{-- Background Video --}}
    <div class="absolute inset-0 z-0">
        @if($videoType === 'youtube' && $videoUrl)
            <iframe
                class="w-full h-full scale-[1.5]! pointer-events-none opacity-40 blur-sm"
                src="https://www.youtube.com/embed/{{ $videoUrl }}?autoplay=1&mute=1&controls=0&loop=1&playlist={{ $videoUrl }}&rel=0&showinfo=0"
                frameborder="0"
                allow="autoplay; encrypted-media"
                allowfullscreen
            ></iframe>
        @elseif($videoType === 'local')
            <video
                autoplay
                muted
                loop
                playsinline
                class="w-full h-full object-cover opacity-40 blur-xs"
            >
                <source src="{{ $videoUrl ?: 'https://assets.mixkit.co/videos/preview/mixkit-slow-motion-video-of-a-dog-running-on-the-grass-24376-large.mp4' }}" type="video/mp4">
            </video>
        @endif
        {{-- Overlay Gradient --}}
        <div class="absolute inset-0 bg-linear-to-b from-zinc-950 via-transparent to-zinc-950 opacity-60"></div>
        <div class="absolute inset-0 bg-primary/20 mix-blend-overlay"></div>
    </div>

    {{-- Content --}}
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay">
            <h1 class="text-5xl lg:text-9xl font-black text-white mb-10 tracking-tighter leading-[0.9] uppercase italic">
                {{ $content['title'] ?? 'Visión en Acción' }}
            </h1>

            @if($content['subtitle'] ?? null)
                <p class="text-xl lg:text-3xl text-zinc-300 max-w-4xl mx-auto mb-16 leading-relaxed font-medium italic opacity-80">
                    {{ $content['subtitle'] }}
                </p>
            @endif

            <div class="flex items-center justify-center gap-6">
                <button class="px-12 py-6 rounded-full bg-white text-zinc-950 text-lg font-black uppercase tracking-[0.3em] shadow-2xl hover:bg-primary hover:text-white transition-all hover:scale-105 active:scale-95">
                    Descubrir Más
                </button>
            </div>
        </x-cms-blocks::animation-wrapper>
    </div>

    {{-- Bottom Fade for Next Section --}}
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-linear-to-t from-zinc-950 to-transparent pointer-events-none"></div>
</section>
