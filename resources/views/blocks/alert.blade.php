@props(['content' => [], 'settings' => []])

@php
    use Osfermedrano\CmsBlocks\Support\SafeUrl;

    $levels = [
        'info' => ['icon' => 'information-circle', 'box' => 'bg-primary/5 border-primary/30 text-zinc-800', 'accent' => 'text-primary'],
        'success' => ['icon' => 'check-circle', 'box' => 'bg-zinc-50 border-zinc-300 text-zinc-800', 'accent' => 'text-primary'],
        'warning' => ['icon' => 'exclamation-triangle', 'box' => 'bg-secondary/10 border-secondary/40 text-zinc-900', 'accent' => 'text-secondary'],
        'urgent' => ['icon' => 'exclamation-circle', 'box' => 'bg-zinc-900 border-zinc-900 text-white', 'accent' => 'text-secondary'],
    ];
    $level = array_key_exists($content['level'] ?? '', $levels) ? $content['level'] : 'info';
    $style = $levels[$level];
    $link = SafeUrl::clean($content['link'] ?? null);
@endphp

@if (!empty($content['text']))
<section class="{{ $settings['padding'] ?? 'py-6' }}">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-level="{{ $level }}" role="{{ $level === 'urgent' ? 'alert' : 'status' }}"
             class="flex flex-col sm:flex-row sm:items-center gap-3 rounded-2xl border-2 px-5 py-4 {{ $style['box'] }}">
            <x-dynamic-component :component="'heroicon-o-'.$style['icon']" class="h-6 w-6 shrink-0 {{ $style['accent'] }}" />
            <p class="flex-1 font-semibold">{{ $content['text'] }}</p>
            @if ($link && !empty($content['link_text']))
                <a {!! SafeUrl::attributes($link) !!} class="shrink-0 text-sm font-black uppercase tracking-widest underline underline-offset-4 {{ $style['accent'] }}">
                    {{ $content['link_text'] }}
                </a>
            @elseif ($link)
                <a {!! SafeUrl::attributes($link) !!} class="shrink-0 text-sm font-black uppercase tracking-widest underline underline-offset-4 {{ $style['accent'] }}">Ver más</a>
            @endif
        </div>
    </div>
</section>
@endif
