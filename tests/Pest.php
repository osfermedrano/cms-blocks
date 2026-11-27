<?php

use Illuminate\Support\Facades\Blade;
use Osfermedrano\CmsBlocks\Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature', 'Unit', 'Arch');

/** Bloques genéricos del MVP (spec CA1). */
const BLOQUES_DEL_PAQUETE = [
    'hero', 'page_header', 'text_content', 'image_text_split', 'cta_section', 'feature_section',
    'stats_grid', 'accordion_faq', 'team_grid', 'grid_list', 'bento_grid', 'marquee', 'sticky_scroll',
    'video_hero', 'pricing_cards', 'newsletter_section', 'contact_section', 'announcement_modal',
    'action_cards_grid', 'circle_links_grid', 'downloads', 'timeline', 'video_embed', 'alert',
];

/**
 * Renderiza un bloque como lo haría la página pública de un proyecto.
 *
 * @param  array<string, mixed>  $content
 * @param  array<string, mixed>  $settings
 */
function renderBloque(string $tipo, array $content = [], array $settings = []): string
{
    return Blade::render(
        '<x-cms-blocks::render :type="$type" :content="$content" :settings="$settings" />',
        ['type' => $tipo, 'content' => $content, 'settings' => $settings],
    );
}
