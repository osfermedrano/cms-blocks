@props(['type', 'content' => [], 'settings' => []])

@php
    $kebab = str_replace('_', '-', (string) $type);
    $projectView = 'components.cms.blocks.'.$kebab;
    $definition = \Osfermedrano\CmsBlocks\Facades\CmsBlocks::get((string) $type);
    $content = is_array($content) ? $content : [];
    $settings = is_array($settings) ? $settings : [];
@endphp

@if (view()->exists($projectView))
    <x-dynamic-component :component="'cms.blocks.'.$kebab" :content="$content" :settings="$settings" />
@elseif ($definition && view()->exists($definition->view))
    <x-dynamic-component :component="'cms-block::'.$kebab" :content="$content" :settings="$settings" />
@elseif (view()->exists('cms-blocks::blocks.'.$kebab))
    {{-- Tipo deshabilitado o sin registrar, pero con vista en el paquete: el contenido guardado sigue visible. --}}
    <x-dynamic-component :component="'cms-block::'.$kebab" :content="$content" :settings="$settings" />
@else
    @php \Illuminate\Support\Facades\Log::warning("cms-blocks: tipo de bloque desconocido [{$type}]"); @endphp
    @if (config('app.debug') && auth()->check())
        <div class="mx-auto my-4 max-w-3xl rounded-lg border border-dashed border-zinc-400 p-4 text-sm text-zinc-600">
            Bloque desconocido: {{ $type }}
        </div>
    @endif
@endif
