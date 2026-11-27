@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }
@endphp

<section
    class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden"
    x-data="{ email: '', submitted: false }"
>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-cms-blocks::animation-wrapper
            :animation="$animation"
            :delay="$delay"
            class="relative rounded-[48px] p-12 lg:p-24 overflow-hidden border border-zinc-100 dark:border-zinc-800 shadow-2xl shadow-zinc-200/50 dark:shadow-none bg-white dark:bg-zinc-900"
        >
            {{-- Background Decors --}}
            <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 h-96 w-96 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/4 h-96 w-96 rounded-full bg-secondary/5 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl lg:text-7xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tighter mb-8 leading-[0.9]">
                        {{ $content['title'] ?? 'Mantente Informado' }}
                    </h2>
                    <p class="text-xl text-zinc-500 dark:text-zinc-400 font-medium italic leading-relaxed">
                        {{ $content['subtitle'] ?? 'Suscríbete para recibir noticias y actualizaciones directamente en tu buzón.' }}
                    </p>
                </div>

                <div class="space-y-6">
                    <div x-show="!submitted" class="flex flex-col gap-5">
                        <div class="relative group">
                            <input
                                type="email"
                                x-model="email"
                                placeholder="tu@email.com"
                                class="w-full bg-zinc-50 dark:bg-zinc-800/50 border-2 border-zinc-100 dark:border-zinc-800 rounded-full py-6 px-10 text-lg! focus:border-primary! focus:ring-0 transition-all outline-hidden italic font-bold"
                            >
                        </div>
                        <button
                            @click="submitted = true; email = ''"
                            class="w-full py-6 rounded-full bg-primary text-white font-black uppercase tracking-[0.15em] shadow-xl shadow-primary/30 hover:scale-105 active:scale-95 transition-all text-sm"
                        >
                            Suscribirme
                        </button>
                    </div>

                    <div
                        x-show="submitted"
                        x-transition
                        x-cloak
                        class="p-10 rounded-[32px] bg-primary/10 dark:bg-primary/20 border-2 border-primary/10 dark:border-primary/30 text-center"
                    >
                        <div class="h-16 w-16 rounded-full bg-primary text-white flex items-center justify-center mx-auto mb-6 shadow-xl shadow-primary/20">
                            <x-heroicon-o-check class="h-8 w-8" />
                        </div>
                        <h3 class="text-2xl font-black text-primary dark:text-primary uppercase italic mb-2">¡Bienvenido a bordo!</h3>
                        <p class="text-primary dark:text-primary font-medium italic">Tu registro ha sido completado con éxito.</p>
                        <button @click="submitted = false" class="mt-6 text-primary dark:text-primary text-xs font-black uppercase tracking-widest hover:underline outline-hidden">
                            Registrar otro email
                        </button>
                    </div>

                    <p class="text-[10px] text-zinc-400 font-bold uppercase tracking-widest text-center italic">
                        Respetamos tu privacidad. Sin spam, solo contenido de valor.
                    </p>
                </div>
            </div>
        </x-cms-blocks::animation-wrapper>
    </div>
</section>
