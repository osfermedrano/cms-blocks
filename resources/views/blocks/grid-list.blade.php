@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'fade-in';
    $delay     = $settings['delay'] ?? 0;

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    $items = \Osfermedrano\CmsBlocks\Support\Content::list($content, 'items');
@endphp

<section 
    class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden"
    x-data="{ 
        open: false, 
        modalTitle: '', 
        modalBody: '', 
        modalIcon: '', 
        modalColor: '' 
    }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (!empty($content['title']))
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-black text-zinc-900 dark:text-white uppercase tracking-tighter italic">{{ $content['title'] }}</h2>
                <div class="w-20 h-1.5 bg-primary rounded-full mx-auto mt-6"></div>
            </x-cms-blocks::animation-wrapper>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($items as $index => $item)
                @php
                    $hasModal = !empty($item['modal_content']);
                    $itemColor = $item['color'] ?? 'var(--color-primary-hex)';
                @endphp
                <x-cms-blocks::animation-wrapper
                    :animation="$animation"
                    :delay="$delay + ($index * 100)"
                >
                    <div
                        x-data="{ hover: false }"
                        @mouseenter="hover = true"
                        @mouseleave="hover = false"
                        @click="
                            if ({{ $hasModal ? 'true' : 'false' }}) {
                                open = true;
                                modalTitle = '{{ e($item['title']) }}';
                                modalBody = {{ json_encode($item['modal_content'] ?? '') }};
                                modalIcon = '{{ $item['icon'] ?? 'check-circle' }}';
                                modalColor = '{{ $itemColor }}';
                            }
                        "
                        class="flex items-center gap-6 p-8 bg-zinc-50 dark:bg-zinc-800 rounded-[32px] border border-zinc-100 dark:border-zinc-700/50 {{ $hasModal ? 'cursor-pointer hover:bg-white dark:hover:bg-zinc-900' : '' }} transition-all duration-500 group"
                        :style="hover && {{ $hasModal ? 'true' : 'false' }} ? 'border-color: {{ $itemColor }}60; box-shadow: 0 25px 50px -12px {{ $itemColor }}15;' : ''"
                    >
                        <div 
                            class="h-16 w-16 rounded-2xl flex items-center justify-center shadow-sm transition-all duration-500 shrink-0"
                            :class="hover ? 'scale-110 shadow-2xl' : ''"
                            :style="hover ? 'background-color: {{ $itemColor }}; color: #ffffff;' : 'background-color: {{ $itemColor }}15; color: {{ $itemColor }};'"
                        >
                            @if($item['icon'] ?? null)
                                <x-dynamic-component :component="'heroicon-o-' . $item['icon']" class="w-8 h-8 transition-transform group-hover:rotate-12" />
                            @else
                                <x-heroicon-o-check-circle class="w-8 h-8 transition-transform group-hover:rotate-12" />
                            @endif
                        </div>

                        <div class="space-y-1">
                            <h4 
                                class="text-xl font-black text-zinc-900 dark:text-white uppercase italic tracking-tighter transition-colors"
                                :style="hover ? 'color: {{ $itemColor }};' : ''"
                            >
                                {{ $item['title'] }}
                            </h4>
                            @if(!empty($item['description']))
                                <p class="text-zinc-500 dark:text-zinc-400 text-sm font-medium italic">
                                    {{ $item['description'] }}
                                </p>
                            @endif
                        </div>
                    </div>
                </x-cms-blocks::animation-wrapper>
            @endforeach
        </div>
    </div>

    {{-- Modern Premium Modal --}}
    <div 
        x-show="open" 
        class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 sm:p-6 lg:p-8"
        style="display: none;"
    >
        {{-- Backdrop --}}
        <div 
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-zinc-950/70 backdrop-blur-md transition-opacity" 
            @click="open = false"
        ></div>

        {{-- Modal Card --}}
        <div 
            x-show="open"
            x-transition:enter="transition ease-out duration-500 transform"
            x-transition:enter-start="opacity-0 scale-90 translate-y-8"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-300 transform"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-90 translate-y-8"
            class="bg-white dark:bg-zinc-900 rounded-[48px] border border-zinc-100 dark:border-zinc-800 w-full max-w-2xl overflow-hidden relative z-10 flex flex-col max-h-[85vh] transition-all duration-300"
            :style="'box-shadow: 0 35px 80px -15px ' + modalColor + '20, 0 0 60px -10px ' + modalColor + '10;'"
        >
            {{-- Header Banner Gradient --}}
            <div 
                class="h-40 w-full relative overflow-hidden shrink-0 flex items-center px-8 border-b border-white/10"
                :style="'background: linear-gradient(135deg, ' + modalColor + 'dd, ' + modalColor + 'ff);'"
            >
                {{-- Decorative background shapes --}}
                <div class="absolute inset-0 opacity-10 pointer-events-none mix-blend-overlay">
                    <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <defs><pattern id="modal-grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.25"/></pattern></defs>
                        <rect width="100" height="100" fill="url(#modal-grid)"/>
                    </svg>
                </div>
                
                {{-- Text Content in Header --}}
                <div class="flex flex-col justify-center h-full max-w-[70%] text-left select-none z-10">
                    <span class="text-[10px] font-black uppercase tracking-[0.25em] text-white/70 block mb-1">Guía de Gestión Local</span>
                    <h3 class="text-2xl lg:text-3xl font-black text-white uppercase italic tracking-tighter leading-tight" x-text="modalTitle"></h3>
                </div>
                
                {{-- Close button in banner --}}
                <button 
                    @click="open = false" 
                    class="absolute top-6 right-6 h-10 w-10 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 flex items-center justify-center text-white transition-all hover:scale-105 active:scale-95 shadow-lg backdrop-blur-sm z-10"
                >
                    <x-heroicon-o-x-mark class="w-6 h-6" />
                </button>
            </div>

            {{-- Floating Icon Container overlapping (Aligned Right) --}}
            <div class="relative shrink-0 h-0">
                <div 
                    class="absolute -top-12 right-20 h-24 w-24 rounded-[32px] flex items-center justify-center text-white shadow-2xl border-4 border-white dark:border-zinc-900 transition-transform duration-500 hover:rotate-6 z-20"
                    :style="'background-color: ' + modalColor"
                >
                    <div x-show="modalIcon === 'heart'"><x-heroicon-o-heart class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'building-office'"><x-heroicon-o-building-office class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'building-storefront'"><x-heroicon-o-building-storefront class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'document-text'"><x-heroicon-o-document-text class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'chat-bubble-left-right'"><x-heroicon-o-chat-bubble-left-right class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'clock'"><x-heroicon-o-clock class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'shield-check'"><x-heroicon-o-shield-check class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'users'"><x-heroicon-o-users class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'identification'"><x-heroicon-o-identification class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'home'"><x-heroicon-o-home class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'map'"><x-heroicon-o-map class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'academic-cap'"><x-heroicon-o-academic-cap class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'musical-note'"><x-heroicon-o-musical-note class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'sun'"><x-heroicon-o-sun class="w-10 h-10" /></div>
                    <div x-show="modalIcon === 'sparkles'"><x-heroicon-o-sparkles class="w-10 h-10" /></div>
                    <div x-show="!['heart', 'building-office', 'building-storefront', 'document-text', 'chat-bubble-left-right', 'clock', 'shield-check', 'users', 'identification', 'home', 'map', 'academic-cap', 'musical-note', 'sun', 'sparkles'].includes(modalIcon)"><x-heroicon-o-check-circle class="w-10 h-10" /></div>
                </div>
            </div>

            {{-- Main Scrollable Body --}}
            <div class="p-8 pt-16 overflow-y-auto space-y-6 flex-1 bg-zinc-50/50 dark:bg-zinc-900/50">

                {{-- Dynamic List Structure Parser --}}
                <div class="space-y-4">
                    <template x-for="(line, idx) in modalBody.split('\n')">
                        <div>
                            {{-- Line is empty --}}
                            <template x-if="line.trim().length === 0">
                                <div class="h-2"></div>
                            </template>

                            {{-- Line starts with bullet or number --}}
                            <template x-if="line.trim().startsWith('•') || line.trim().startsWith('-') || line.trim().match(/^\d+\./)">
                                <div class="flex items-start gap-4 p-5 bg-white dark:bg-zinc-800 rounded-3xl border border-zinc-100 dark:border-zinc-800 hover:shadow-lg hover:shadow-zinc-200/20 dark:hover:shadow-none hover:-translate-y-0.5 transition-all duration-300">
                                    <div class="h-6 w-6 rounded-full flex items-center justify-center shrink-0 mt-0.5" :style="'background-color: ' + modalColor + '15; color: ' + modalColor">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                        </svg>
                                    </div>
                                    <span class="text-zinc-700 dark:text-zinc-300 text-base font-semibold italic leading-relaxed" x-text="line.replace(/^[•\-\s]+/, '').replace(/^\d+\.\s*/, '')"></span>
                                </div>
                            </template>

                            {{-- Normal lines / headings --}}
                            <template x-if="!line.trim().startsWith('•') && !line.trim().startsWith('-') && !line.trim().match(/^\d+\./) && line.trim().length > 0">
                                <div class="mt-6 mb-2">
                                    <template x-if="line.includes(':')">
                                        <div class="p-6 bg-white dark:bg-zinc-800 rounded-3xl border border-zinc-100 dark:border-zinc-800 shadow-sm">
                                            <span class="block text-xs font-black uppercase tracking-widest mb-2" :style="'color: ' + modalColor" x-text="line.split(':')[0] + ':'"></span>
                                            <span class="text-zinc-600 dark:text-zinc-400 text-sm font-semibold italic whitespace-pre-line" x-text="line.split(':').slice(1).join(':').trim()"></span>
                                        </div>
                                    </template>
                                    <template x-if="!line.includes(':')">
                                        <h5 class="text-sm font-black uppercase tracking-[0.2em]" :style="'color: ' + modalColor" x-text="line"></h5>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Footer actions --}}
            <div class="p-8 border-t border-zinc-100 dark:border-zinc-800 bg-white dark:bg-zinc-900 flex justify-end gap-4 shrink-0">
                <button 
                    @click="open = false"
                    class="px-8 py-4 rounded-full bg-zinc-950 hover:bg-zinc-800 dark:bg-white dark:hover:bg-zinc-100 text-white dark:text-zinc-900 font-black uppercase tracking-widest text-xs shadow-xl hover:-translate-y-0.5 transition-all duration-300 active:scale-95"
                >
                    Entendido
                </button>
            </div>
        </div>
    </div>
</section>
