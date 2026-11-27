@props(['content' => [], 'settings' => []])

@php
    use Osfermedrano\CmsBlocks\Support\Content;
    use Osfermedrano\CmsBlocks\Support\SafeUrl;
    use Osfermedrano\CmsBlocks\VisualSettings;

    $animation = $settings['animation'] ?? 'fade-in';
    $delay = (int) ($settings['delay'] ?? 0);
    $bgClass = VisualSettings::background($settings['background'] ?? null);
    $customBg = VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText = VisualSettings::color($settings['custom_text_color'] ?? null);

    $items = collect(Content::list($content, 'items'))
        ->filter(fn ($i) => SafeUrl::clean($i['url'] ?? null) !== null)
        ->map(function ($i) {
            $path = parse_url((string) $i['url'], PHP_URL_PATH) ?: '';
            $ext = strtoupper(pathinfo($path, PATHINFO_EXTENSION));

            return $i + ['ext' => $ext !== '' && strlen($ext) <= 5 ? $ext : 'LINK'];
        })
        ->values();
@endphp

@if ($items->isNotEmpty() || !empty($content['title']))
<section class="{{ $settings['padding'] ?? 'py-16' }} {{ $bgClass }}" @if($customBg) style="background-color: {{ $customBg }};" @endif>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (!empty($content['title']))
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="mb-10">
                <h2 class="text-3xl lg:text-4xl font-black uppercase italic tracking-tighter {{ $customText ? '' : 'text-zinc-900' }}" @if($customText) style="color: {{ $customText }};" @endif>
                    {{ $content['title'] }}
                </h2>
            </x-cms-blocks::animation-wrapper>
        @endif

        <ul class="divide-y divide-zinc-100 rounded-3xl border border-zinc-100 bg-white shadow-sm">
            @foreach ($items as $index => $item)
                <li>
                    <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay + $index * 60">
                        <a {!! SafeUrl::attributes($item['url']) !!} class="group flex items-center gap-4 p-5 hover:bg-primary/5 transition-colors">
                            <span class="shrink-0 inline-flex h-12 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary text-xs font-black tracking-wider">{{ $item['ext'] }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-bold text-zinc-900 group-hover:text-primary">{{ $item['title'] ?? 'Documento' }}</span>
                                @if (!empty($item['description']))
                                    <span class="block text-sm text-zinc-500">{{ $item['description'] }}</span>
                                @endif
                            </span>
                            <x-heroicon-o-arrow-down-tray class="h-5 w-5 shrink-0 text-zinc-400 group-hover:text-primary" />
                        </a>
                    </x-cms-blocks::animation-wrapper>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
