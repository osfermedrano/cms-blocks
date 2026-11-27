# osfermedrano/cms-blocks

Bloques de page builder compartidos entre los CMS Laravel (Livewire 4 + Tailwind v4). Un arreglo en el paquete llega a todos los proyectos con `composer update`.

## Instalación

```bash
composer config repositories.cms-blocks vcs https://github.com/osfermedrano/cms-blocks
composer require osfermedrano/cms-blocks
```

En `resources/css/app.css`:

```css
@import "../../vendor/osfermedrano/cms-blocks/resources/css/cms-blocks.css";
@source "../../vendor/osfermedrano/cms-blocks/resources/views";
```

El proyecto debe definir `--color-primary` y `--color-secondary` en su `@theme`. Los bloques nunca usan colores fijos.

## Renderizar una página

```blade
@foreach ($page->blocks as $block)
    <x-cms-blocks::render :type="$block->type" :content="$block->content" :settings="$block->settings" />
@endforeach
```

Si el proyecto tiene `resources/views/components/cms/blocks/{tipo-en-kebab}.blade.php`, **esa vista gana** sobre la del paquete. Así se sobrescribe un bloque o se agregan bloques propios del proyecto (por ejemplo, los que consultan modelos).

Un tipo desconocido no rompe la página: no muestra nada y deja un warning en el log.

## Registrar un bloque propio

En el `AppServiceProvider` del proyecto:

```php
use Osfermedrano\CmsBlocks\BlockDefinition;
use Osfermedrano\CmsBlocks\Facades\CmsBlocks;

CmsBlocks::register(
    BlockDefinition::make('postgrad_catalog')
        ->label('Catálogo de posgrado')
        ->icon('academic-cap')
        ->group('Posgrado')
        ->defaults(['title' => 'Oferta académica'])
        ->editorView('admin.blocks.postgrad-catalog')
);
```

Vista pública: `resources/views/components/cms/blocks/postgrad-catalog.blade.php`.

## Editor de bloques

Cada bloque trae su editor en `cms-blocks::editor.{tipo}`, más el panel compartido `cms-blocks::editor.visual-settings`. El formulario Livewire del proyecto debe exponer:

| Miembro | Uso |
|---|---|
| `public array $content` | campos del bloque (`wire:model="content.title"`) |
| `public array $settings` | ajustes visuales |
| `addItem(string $campo)` | agrega un ítem a una lista (`items`, `features`, `stats`, `members`) |
| `removeItem(string $campo, int $indice)` | quita un ítem |

```blade
@include(CmsBlocks::get($type)->editorView)
@if (CmsBlocks::get($type)->hasVisualSettings)
    @include('cms-blocks::editor.visual-settings')
@endif
```

Valores iniciales de un bloque nuevo: `CmsBlocks::get($type)->defaults()` y `Osfermedrano\CmsBlocks\VisualSettings::defaults()`.

## Bloques incluidos

| Grupo | Tipos |
|---|---|
| Cabeceras | `hero`, `page_header`, `video_hero`, `alert` |
| Contenido | `text_content`, `image_text_split`, `sticky_scroll`, `timeline`, `accordion_faq`, `downloads`, `video_embed` |
| Listas y grillas | `feature_section`, `grid_list`, `bento_grid`, `stats_grid`, `team_grid`, `action_cards_grid`, `circle_links_grid`, `pricing_cards`, `marquee` |
| Conversión | `cta_section`, `contact_section`, `newsletter_section`, `announcement_modal` |

Los bloques que consultan modelos (noticias, galerías, testimonios, sponsors) siguen viviendo en cada proyecto como override.

## Configuración

`php artisan vendor:publish --tag=cms-blocks-config`

| Clave | Uso |
|---|---|
| `disabled` | tipos que no aparecen en "agregar bloque" (los ya guardados siguen visibles) |
| `contact_form_component` | componente Livewire del formulario de contacto (`null` = sin formulario) |
| `contact.email`, `contact.phone` | datos de contacto por defecto |

## Seguridad

- Texto enriquecido filtrado con lista blanca (`Support\SafeHtml`).
- Enlaces: solo `http(s)`, rutas, anclas, `mailto:` y `tel:` (`Support\SafeUrl`). Los externos abren en pestaña nueva.
- Colores personalizados: solo hexadecimales.
- Video: solo YouTube (por `youtube-nocookie.com`) y Vimeo, a partir de la URL. No se aceptan iframes pegados.

## Regla de mantenimiento

**No editar bloques del paquete dentro de un proyecto.** Si hace falta un cambio para todos, va acá. Si es solo de ese proyecto, va como override.

## Desarrollo

```bash
composer install
composer test      # Pest + Testbench
composer analyse   # Larastan nivel 6
```
