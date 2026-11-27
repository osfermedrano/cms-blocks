@props(['content' => [], 'settings' => []])

@php
    use Osfermedrano\CmsBlocks\Support\Content;
    use Osfermedrano\CmsBlocks\VisualSettings;

    $animation = $settings['animation'] ?? 'fade-in';
    $delay = (int) ($settings['delay'] ?? 0);
    $bgClass = VisualSettings::background($settings['background'] ?? null);
    $customBg = VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText = VisualSettings::color($settings['custom_text_color'] ?? null);
    $items = Content::list($content, 'items');
@endphp

<section class="{{ $settings['padding'] ?? 'py-16' }} {{ $bgClass }}" @if($customBg) style="background-color: {{ $customBg }};" @endif>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (!empty($content['title']))
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="mb-12">
                <h2 class="text-3xl lg:text-5xl font-black uppercase italic tracking-tighter {{ $customText ? '' : 'text-zinc-900' }}" @if($customText) style="color: {{ $customText }};" @endif>
                    {{ $content['title'] }}
                </h2>
            </x-cms-blocks::animation-wrapper>
        @endif

        <ol class="relative border-s-2 border-primary/20 ms-3 space-y-10">
            @foreach ($items as $index => $item)
                <li class="ms-8">
                    <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay + $index * 100">
                        <span class="absolute -start-[9px] mt-1.5 h-4 w-4 rounded-full border-4 border-white bg-primary shadow"></span>
                        @if (!empty($item['date']))
                            <p class="text-xs font-black uppercase tracking-widest text-primary">{{ $item['date'] }}</p>
                        @endif
                        @if (!empty($item['title']))
                            <h3 class="mt-1 text-xl font-bold text-zinc-900">{{ $item['title'] }}</h3>
                        @endif
                        @if (!empty($item['body']))
                            <p class="mt-2 text-zinc-600 leading-relaxed">{{ $item['body'] }}</p>
                        @endif
                    </x-cms-blocks::animation-wrapper>
                </li>
            @endforeach
        </ol>
    </div>
</section>
