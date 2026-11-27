<?php

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Log;

// CA4
it('renderiza el componente del paquete con content y settings', function () {
    expect(renderBloque('page_header', ['title' => 'Posgrado', 'subtitle' => 'Formación de cuarto nivel']))
        ->toContain('Posgrado')
        ->toContain('Formación de cuarto nivel');
});

it('usa la vista del proyecto si existe una con el mismo tipo', function () {
    $this->proyectoConVista('page-header', '@props(["content", "settings"])<div>Encabezado propio: {{ $content["title"] }}</div>');

    expect(renderBloque('page_header', ['title' => 'Posgrado']))
        ->toContain('Encabezado propio: Posgrado');
});

it('renderiza un bloque de dominio que solo existe en el proyecto', function () {
    $this->proyectoConVista('postgrad-catalog', '@props(["content", "settings"])<div>Catálogo: {{ $content["title"] }}</div>');

    expect(renderBloque('postgrad_catalog', ['title' => 'Oferta académica']))
        ->toContain('Catálogo: Oferta académica');
});

// CA5
it('no rompe la página ante un tipo desconocido y lo registra en el log', function () {
    Log::spy();
    config(['app.debug' => false]);

    expect(trim(renderBloque('tipo_inexistente')))->toBe('');

    Log::shouldHaveReceived('warning')->withArgs(fn ($mensaje) => str_contains($mensaje, 'tipo_inexistente'))->once();
});

it('muestra un aviso del tipo desconocido solo a usuarios logueados con debug activo', function () {
    config(['app.debug' => true]);

    expect(renderBloque('tipo_inexistente'))->not->toContain('tipo_inexistente');

    $this->actingAs(new User);

    expect(renderBloque('tipo_inexistente'))->toContain('Bloque desconocido: tipo_inexistente');
});
