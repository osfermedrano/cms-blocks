@props(['content', 'settings'])

@php
    $animation = $settings['animation'] ?? 'none';
    $delay     = $settings['delay'] ?? 0;

    $bgClass = $settings['background'] ?? 'bg-white';
    if ($bgClass === 'bg-mesh') {
        $bgClass = 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh';
    }

    $isInverted = $settings['is_inverted'] ?? false;
    $customBg   = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_bg_color'] ?? null);
    $customText = \Osfermedrano\CmsBlocks\VisualSettings::color($settings['custom_text_color'] ?? null);

    $sectionStyle = $customBg   ? "background-color: {$customBg};" : "";
    $textStyle    = $customText ? "color: {$customText};"          : "";

    $rawImage = $content['image'] ?? null;
    $imageUrl = null;
    if ($rawImage) {
        if (str_starts_with($rawImage, 'http://') || str_starts_with($rawImage, 'https://')) {
            $imageUrl = $rawImage;
        } elseif (str_starts_with($rawImage, '/')) {
            $imageUrl = $rawImage;
        } elseif (str_starts_with($rawImage, 'storage/')) {
            $imageUrl = asset($rawImage);
        } else {
            $imageUrl = asset('storage/' . $rawImage);
        }
    }

    $imageCaption = $content['image_caption'] ?? null;
@endphp

<section class="{{ $settings['padding'] ?? 'py-24' }} {{ $bgClass }} overflow-hidden" style="{{ $sectionStyle }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10 lg:gap-8 items-center">

            {{-- Image columns (2/5) --}}
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay" class="lg:col-span-2 relative {{ ($settings['image_position'] ?? 'left') === 'right' ? 'lg:order-last' : '' }}">
                <div class="relative aspect-4/5 rounded-[48px] overflow-hidden shadow-2xl shadow-zinc-950/10 group isolate">
                    @if($imageUrl)
                        <img src="{{ $imageUrl }}" alt="{{ $content['title'] ?? '' }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-1000 group-hover:scale-105">
                        <div class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent"></div>
                    @else
                        <div class="absolute inset-0 bg-linear-to-br from-primary/20 via-zinc-100 to-zinc-50 dark:from-primary/20 dark:via-zinc-900 dark:to-zinc-950 flex items-center justify-center">
                            <x-heroicon-o-building-library class="h-20 w-20 text-primary/40" />
                        </div>
                    @endif

                    @if($imageCaption)
                        <div class="absolute bottom-0 left-0 right-0 p-8">
                            <p class="text-white text-xs font-black uppercase tracking-[0.2em] italic">{{ $imageCaption }}</p>
                        </div>
                    @endif
                </div>

                {{-- Decorative offset frame --}}
                <div class="absolute -bottom-6 -right-6 -z-10 h-full w-full rounded-[48px] border-4 border-primary/20 hidden lg:block"></div>
            </x-cms-blocks::animation-wrapper>

            {{-- Text columns (3/5) --}}
            <x-cms-blocks::animation-wrapper :animation="$animation" :delay="$delay + 150" class="lg:col-span-3">
                @if(!empty($content['title']))
                    <span class="inline-block h-1.5 w-16 bg-primary rounded-full mb-8 shadow-lg shadow-primary/20"></span>
                    <h2 class="text-3xl lg:text-6xl font-black uppercase tracking-tighter italic leading-none mb-10 {{ $isInverted ? 'text-white' : 'text-zinc-900 dark:text-white' }}" style="{{ $textStyle }}">
                        {{ $content['title'] }}
                    </h2>
                @endif

                <div class="max-w-none prose prose-zinc lg:prose-lg prose-headings:font-black prose-headings:uppercase prose-headings:italic prose-a:text-primary prose-a:no-underline hover:prose-a:underline prose-blockquote:border-primary prose-blockquote:rounded-3xl prose-blockquote:p-8
                    {{ $isInverted ? 'prose-invert prose-p:text-white/80' : 'prose-p:text-zinc-600 dark:prose-invert dark:prose-p:text-zinc-400' }}"
                    style="{{ $textStyle }}">
                    {!! \Osfermedrano\CmsBlocks\Support\SafeHtml::clean($content['body'] ?? '') !!}
                </div>
            </x-cms-blocks::animation-wrapper>
        </div>
    </div>
</section>
