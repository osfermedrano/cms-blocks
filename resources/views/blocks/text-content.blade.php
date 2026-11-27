@props(['content', 'settings'])

@php
    $animation    = $settings['animation'] ?? 'fade-in';
    $delay        = $settings['delay'] ?? 0;
    $isInverted   = $settings['is_inverted'] ?? false;
    $customBg     = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText   = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_text_color'] ?? null);

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    $sectionStyle = $customBg   ? "background-color: {$customBg};" : "";
    $textStyle    = $customText ? "color: {$customText};"          : "";
@endphp

<section class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden" style="{{ $sectionStyle }}">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay">
            @if($content['title'] ?? null)
                <h2 class="text-3xl! lg:text-5xl! font-black mb-12 tracking-tighter uppercase italic leading-tight {{ $isInverted ? 'text-white' : 'text-zinc-900' }}" style="{{ $textStyle }}">
                    {{ $content['title'] }}
                </h2>
            @endif

            <div class="max-w-none prose prose-zinc lg:prose-xl prose-headings:font-black prose-headings:uppercase prose-headings:italic prose-a:text-primary prose-a:no-underline hover:prose-a:underline prose-img:rounded-[32px] prose-blockquote:border-primary prose-blockquote:rounded-3xl prose-blockquote:p-8
                {{ $isInverted ? 'prose-invert prose-headings:text-white prose-p:text-white/80 prose-blockquote:bg-white/5' : 'prose-headings:text-zinc-900 prose-p:text-zinc-600 prose-blockquote:bg-zinc-50' }}"
                style="{{ $textStyle }}">
                {!! \Osfermedrano\CmsBlocks\Support\SafeHtml::clean($content['body'] ?? '') !!}
            </div>
        </x-cms-blocks::animation-wrapper>
    </div>
</section>
