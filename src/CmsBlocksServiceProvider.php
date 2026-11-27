<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class CmsBlocksServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/cms-blocks.php', 'cms-blocks');

        $this->app->singleton(BlockRegistry::class, function (): BlockRegistry {
            $registry = new BlockRegistry;
            foreach (self::builtInBlocks() as $block) {
                $registry->register($block);
            }

            return $registry;
        });
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'cms-blocks');
        Blade::anonymousComponentNamespace('cms-blocks::components', 'cms-blocks');
        // Cada bloque es un componente anónimo: <x-cms-block::hero :content :settings />
        Blade::anonymousComponentNamespace('cms-blocks::blocks', 'cms-block');

        $this->publishes([__DIR__.'/../config/cms-blocks.php' => config_path('cms-blocks.php')], 'cms-blocks-config');
        $this->publishes([__DIR__.'/../resources/views/blocks' => resource_path('views/vendor/cms-blocks/blocks')], 'cms-blocks-views');
    }

    /**
     * @return array<int, BlockDefinition>
     */
    public static function builtInBlocks(): array
    {
        $cabeceras = 'Cabeceras';
        $contenido = 'Contenido';
        $grillas = 'Listas y grillas';
        $conversion = 'Conversión';

        return [
            BlockDefinition::make('hero')->label('Cabecera (Hero)')->icon('photo')->group($cabeceras)->defaults([
                'title' => 'Título principal', 'subtitle' => 'Una frase que explique de qué trata esta página.',
                'cta_text' => 'Conocer más', 'cta_link' => '#', 'image' => '',
            ]),
            BlockDefinition::make('page_header')->label('Encabezado de página')->icon('bars-3-bottom-left')->group($cabeceras)->defaults([
                'title' => 'Título de la página', 'subtitle' => '',
            ]),
            BlockDefinition::make('video_hero')->label('Cabecera con video')->icon('film')->group($cabeceras)->defaults([
                'title' => 'Título principal', 'subtitle' => '', 'video_url' => '', 'video_type' => 'youtube',
            ]),
            BlockDefinition::make('alert')->label('Aviso destacado')->icon('exclamation-triangle')->group($cabeceras)->defaults([
                'level' => 'info', 'text' => 'Texto del aviso.', 'link_text' => '', 'link' => '',
            ]),

            BlockDefinition::make('text_content')->label('Texto libre')->icon('document-text')->group($contenido)->defaults([
                'title' => 'Título de la sección', 'body' => '<p>Escribí aquí el contenido.</p>',
            ]),
            BlockDefinition::make('image_text_split')->label('Imagen + texto')->icon('photo')->group($contenido)->defaults([
                'title' => 'Título de la sección', 'body' => '<p>Escribí aquí el contenido.</p>', 'image' => '', 'image_caption' => '',
            ]),
            BlockDefinition::make('sticky_scroll')->label('Relato con scroll')->icon('queue-list')->group($contenido)->defaults([
                'title' => 'Paso a paso', 'items' => [
                    ['title' => 'Primer paso', 'body' => 'Descripción del paso.', 'image' => ''],
                    ['title' => 'Segundo paso', 'body' => 'Descripción del paso.', 'image' => ''],
                ],
            ]),
            BlockDefinition::make('timeline')->label('Línea de tiempo')->icon('clock')->group($contenido)->defaults([
                'title' => 'Historia', 'items' => [
                    ['date' => '1973', 'title' => 'Hito', 'body' => 'Descripción del hito.'],
                ],
            ]),
            BlockDefinition::make('accordion_faq')->label('Preguntas frecuentes')->icon('question-mark-circle')->group($contenido)->defaults([
                'title' => 'Preguntas frecuentes', 'items' => [
                    ['question' => '¿Pregunta?', 'answer' => '<p>Respuesta.</p>'],
                ],
            ]),
            BlockDefinition::make('downloads')->label('Descargas')->icon('arrow-down-tray')->group($contenido)->defaults([
                'title' => 'Documentos', 'items' => [],
            ]),
            BlockDefinition::make('video_embed')->label('Video (YouTube / Vimeo)')->icon('play-circle')->group($contenido)->defaults([
                'title' => '', 'url' => '', 'caption' => '',
            ]),

            BlockDefinition::make('feature_section')->label('Características')->icon('sparkles')->group($grillas)->defaults([
                'title' => 'Lo que ofrecemos', 'features' => [
                    ['title' => 'Característica', 'description' => 'Descripción breve.', 'icon' => 'star'],
                ],
            ]),
            BlockDefinition::make('grid_list')->label('Lista con íconos')->icon('list-bullet')->group($grillas)->defaults([
                'title' => 'Servicios', 'items' => [['title' => 'Ítem', 'icon' => 'check-circle']],
            ]),
            BlockDefinition::make('bento_grid')->label('Grilla bento')->icon('squares-2x2')->group($grillas)->defaults([
                'title' => 'Áreas', 'subtitle' => '', 'items' => [
                    ['title' => 'Área principal', 'description' => 'Descripción.', 'size' => 'large', 'icon' => 'bolt'],
                    ['title' => 'Área secundaria', 'description' => 'Descripción.', 'size' => 'small', 'icon' => 'shield-check'],
                ],
            ]),
            BlockDefinition::make('stats_grid')->label('Cifras')->icon('chart-bar')->group($grillas)->defaults([
                'title' => 'En números', 'stats' => [['label' => 'Estudiantes', 'value' => '1000', 'icon' => 'users']],
            ]),
            BlockDefinition::make('team_grid')->label('Equipo')->icon('user-group')->group($grillas)->defaults([
                'title' => 'Equipo', 'members' => [['name' => 'Nombre Apellido', 'role' => 'Cargo', 'bio' => '', 'image' => '']],
            ]),
            BlockDefinition::make('action_cards_grid')->label('Tarjetas de acción')->icon('rectangle-group')->group($grillas)->defaults([
                'title' => '', 'items' => [],
            ]),
            BlockDefinition::make('circle_links_grid')->label('Accesos rápidos')->icon('link')->group($grillas)->defaults([
                'title' => '', 'items' => [],
            ]),
            BlockDefinition::make('pricing_cards')->label('Tarjetas de precios')->icon('currency-dollar')->group($grillas)->defaults([
                'title' => 'Aranceles', 'items' => [],
            ]),
            BlockDefinition::make('marquee')->label('Cinta deslizante')->icon('arrows-right-left')->group($grillas)->defaults([
                'title' => '', 'subtitle' => '', 'items' => [],
            ]),

            BlockDefinition::make('cta_section')->label('Llamada a la acción')->icon('megaphone')->group($conversion)->defaults([
                'title' => 'Título de la llamada', 'subtitle' => '', 'cta_text' => 'Ir', 'cta_link' => '#',
            ]),
            BlockDefinition::make('contact_section')->label('Formulario de contacto')->icon('envelope')->group($conversion)->defaults([
                'title' => 'Contacto', 'subtitle' => '',
            ]),
            BlockDefinition::make('newsletter_section')->label('Suscripción')->icon('envelope-open')->group($conversion)->defaults([
                'title' => 'Mantenete informado', 'subtitle' => '',
            ]),
            BlockDefinition::make('announcement_modal')->label('Aviso emergente')->icon('bell-alert')->group($conversion)
                ->withoutVisualSettings()->defaults([
                    'title' => 'Aviso importante', 'body' => '', 'image' => '', 'cta_text' => '', 'cta_link' => '',
                ]),
        ];
    }
}
