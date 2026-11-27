<?php

use Osfermedrano\CmsBlocks\Facades\CmsBlocks;
use Osfermedrano\CmsBlocks\VisualSettings;

// CA6
it('renderiza cada bloque del paquete con su contenido y ajustes por defecto', function (string $tipo) {
    $bloque = CmsBlocks::get($tipo);

    $html = renderBloque($tipo, $bloque->defaults(), VisualSettings::defaults());

    expect($html)->toBeString();
})->with(fn () => BLOQUES_DEL_PAQUETE);

it('renderiza cada bloque sin romperse con contenido vacío', function (string $tipo) {
    expect(renderBloque($tipo, [], []))->toBeString();
})->with(fn () => BLOQUES_DEL_PAQUETE);

it('los defaults visuales mantienen el contrato actual de los CMS', function () {
    expect(VisualSettings::defaults())->toBe([
        'padding' => 'py-16',
        'background' => 'bg-white',
        'animation' => 'fade-in',
        'delay' => 0,
        'is_inverted' => false,
        'custom_bg_color' => '',
        'custom_text_color' => '',
        'custom_subtitle_color' => '',
    ]);
});
