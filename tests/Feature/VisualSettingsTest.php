<?php

// CA7: contrato de ajustes visuales compartido por todos los bloques.
$contenido = ['title' => 'Inscripciones abiertas', 'subtitle' => 'Maestría en Producción Animal Subtropical'];

it('aplica el padding elegido', function () use ($contenido) {
    expect(renderBloque('cta_section', $contenido, ['padding' => 'py-40']))->toContain('py-40');
});

it('aplica el fondo elegido', function () use ($contenido) {
    expect(renderBloque('cta_section', $contenido, ['background' => 'bg-zinc-950 text-white']))
        ->toContain('bg-zinc-950 text-white');
});

it('reemplaza bg-mesh por el degradé animado', function () use ($contenido) {
    expect(renderBloque('cta_section', $contenido, ['background' => 'bg-mesh']))
        ->toContain('animate-mesh')
        ->not->toContain('"bg-mesh');
});

it('aplica la animación de entrada una sola vez al entrar en pantalla', function () use ($contenido) {
    expect(renderBloque('cta_section', $contenido, ['animation' => 'slide-up']))
        ->toContain('x-intersect.once')
        ->toContain('opacity-0 translate-y-16');
});

it('no agrega animación si se elige ninguna', function () use ($contenido) {
    expect(renderBloque('cta_section', $contenido, ['animation' => 'none']))
        ->not->toContain('x-intersect');
});

it('aplica el retraso de animación en milisegundos', function () use ($contenido) {
    expect(renderBloque('cta_section', $contenido, ['animation' => 'fade-in', 'delay' => 300]))
        ->toContain('transition-delay: 300ms');
});

it('aplica colores personalizados de fondo y texto', function () use ($contenido) {
    expect(renderBloque('hero', $contenido, ['custom_bg_color' => '#221E37', 'custom_text_color' => '#ECC10E']))
        ->toContain('background-color: #221E37')
        ->toContain('color: #ECC10E');
});

it('fuerza texto claro cuando el bloque está invertido', function () use ($contenido) {
    expect(renderBloque('hero', $contenido, ['is_inverted' => true]))->toContain('text-white');
});

it('aplica el color de subtítulo personalizado', function () use ($contenido) {
    expect(renderBloque('hero', $contenido, ['custom_subtitle_color' => '#7A5F00']))->toContain('color: #7A5F00');
});

it('descarta colores personalizados que no son hexadecimales', function () use ($contenido) {
    expect(renderBloque('hero', $contenido, ['custom_bg_color' => 'red;background-image:url(x)']))
        ->not->toContain('background-image:url(x)');
});
