@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $bgClass = $settings['background'] ?? 'bg-zinc-50';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }
@endphp

<section class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden relative isolate">
    {{-- Decorative backgrounds --}}
    <div class="absolute top-0 right-0 w-1/3 h-full bg-linear-to-l from-primary/5 to-transparent pointer-events-none opacity-50"></div>
    <div class="absolute bottom-0 left-0 w-1/3 h-full bg-linear-to-r from-primary/5 to-transparent pointer-events-none opacity-30"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-32 items-center">
            {{-- Info Panel --}}
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="space-y-12">
                <div>
                    <span class="inline-block px-5 py-2 rounded-2xl bg-primary text-white text-[10px] font-black uppercase tracking-[0.3em] mb-8 shadow-xl shadow-primary/20 italic">
                        {{ $content['badge'] ?? 'Contacto Directo' }}
                    </span>
                    <h2 class="text-4xl lg:text-7xl font-black text-zinc-900 dark:text-white uppercase tracking-tighter italic leading-none mb-10">
                        {{ $content['title'] ?? 'Conversemos hoy mismo' }}
                    </h2>
                    <p class="text-xl text-zinc-500 dark:text-zinc-400 leading-relaxed italic font-medium max-w-lg">
                        {{ $content['subtitle'] ?? 'Estamos aquí para escucharte y responder tus dudas. Tu mensaje es el primer paso para una gran colaboración.' }}
                    </p>
                </div>

                @php
                    $contactEmail = $content['email'] ?? config('cms-blocks.contact.email');
                    $contactPhone = $content['phone'] ?? config('cms-blocks.contact.phone');
                @endphp
                <div class="space-y-10">
                    @if ($contactEmail)
                    <div class="flex items-center gap-8 group">
                        <div class="w-16 h-16 bg-white dark:bg-zinc-800 rounded-2xl flex items-center justify-center text-primary shadow-xl shadow-zinc-200/50 dark:shadow-none shrink-0 border border-zinc-100 dark:border-zinc-700 group-hover:scale-110 transition-all">
                            <x-heroicon-o-envelope-open class="w-8 h-8" />
                        </div>
                        <div>
                            <h4 class="font-black text-zinc-400 uppercase text-[10px] tracking-[0.3em] mb-2 italic">Correo Electrónico</h4>
                            <p class="text-xl font-bold text-zinc-900 dark:text-white italic tracking-tight break-all select-all">{{ $contactEmail }}</p>
                        </div>
                    </div>
                    @endif

                    @if ($contactPhone)
                    <div class="flex items-center gap-8 group">
                        <div class="w-16 h-16 bg-white dark:bg-zinc-800 rounded-2xl flex items-center justify-center text-primary shadow-xl shadow-zinc-200/50 dark:shadow-none shrink-0 border border-zinc-100 dark:border-zinc-700 group-hover:scale-110 transition-all">
                            <x-heroicon-o-phone class="w-8 h-8" />
                        </div>
                        <div>
                            <h4 class="font-black text-zinc-400 uppercase text-[10px] tracking-[0.3em] mb-2 italic">Línea Directa</h4>
                            <p class="text-xl font-bold text-zinc-900 dark:text-white italic tracking-tight">{{ $contactPhone }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </x-cms-blocks::animation-wrapper>

            {{-- Form Card --}}
            <div class="bg-white dark:bg-zinc-900 rounded-[48px] p-10 lg:p-16 shadow-2xl shadow-zinc-200/50 dark:shadow-none border border-zinc-50 dark:border-zinc-800 relative group overflow-hidden">
                {{-- Interior Glow --}}
                <div class="absolute -top-10 -right-10 h-40 w-40 bg-linear-to-br from-primary/10 to-transparent blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>

                <div class="relative z-10">
                    @php $contactForm = config('cms-blocks.contact_form_component'); @endphp
                    @if ($contactForm && class_exists(\Livewire\Livewire::class))
                        @livewire($contactForm)
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
