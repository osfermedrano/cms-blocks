@props(['content' => [], 'settings' => []])

@php
    use Osfermedrano\CmsBlocks\Support\VideoUrl;
    use Osfermedrano\CmsBlocks\VisualSettings;

    $animation = $settings['animation'] ?? 'fade-in';
    $delay = (int) ($settings['delay'] ?? 0);
    $bgClass = VisualSettings::background($settings['background'] ?? null);
    $customBg = VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText = VisualSettings::color($settings['custom_text_color'] ?? null);
    $embed = VideoUrl::embed($content['url'] ?? null);
@endphp

@if ($embed)
<section class="{{ $settings['padding'] ?? 'py-16' }} {{ $bgClass }}" @if($customBg) style="background-color: {{ $customBg }};" @endif>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (!empty($content['title']))
            <h2 class="mb-8 text-3xl lg:text-4xl font-black uppercase italic tracking-tighter text-center {{ $customText ? '' : 'text-zinc-900' }}" @if($customText) style="color: {{ $customText }};" @endif>
                {{ $content['title'] }}
            </h2>
        @endif
        <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay">
            <div class="relative aspect-video w-full overflow-hidden rounded-3xl bg-zinc-900 shadow-xl">
                <iframe src="{{ $embed }}" title="{{ $content['title'] ?? 'Video' }}" class="absolute inset-0 h-full w-full"
                        loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </x-cms-blocks::animation-wrapper>
        @if (!empty($content['caption']))
            <p class="mt-4 text-center text-sm text-zinc-500">{{ $content['caption'] }}</p>
        @endif
    </div>
</section>
@endif
