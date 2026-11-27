<?php

use Osfermedrano\CmsBlocks\BlockDefinition;
use Osfermedrano\CmsBlocks\Facades\CmsBlocks;

// CA1
it('registra los 24 bloques del MVP con etiqueta, ícono, grupo y defaults', function () {
    expect(CmsBlocks::all()->keys()->sort()->values()->all())
        ->toBe(collect(BLOQUES_DEL_PAQUETE)->sort()->values()->all());

    foreach (CmsBlocks::all() as $tipo => $bloque) {
        expect($bloque)->toBeInstanceOf(BlockDefinition::class)
            ->and($bloque->type)->toBe($tipo)
            ->and($bloque->label)->not->toBeEmpty()
            ->and($bloque->icon)->not->toBeEmpty()
            ->and($bloque->group)->not->toBeEmpty()
            ->and($bloque->defaults())->toBeArray();
    }
});

it('agrupa los bloques en un orden estable para el panel de agregar bloque', function () {
    $primera = CmsBlocks::grouped()->map(fn ($bloques) => $bloques->keys()->all())->all();
    $segunda = CmsBlocks::grouped()->map(fn ($bloques) => $bloques->keys()->all())->all();

    expect($primera)->toBe($segunda)
        ->and(array_keys($primera))->toContain('Cabeceras', 'Contenido');
});

// CA2
it('permite a un proyecto registrar un bloque propio', function () {
    CmsBlocks::register(
        BlockDefinition::make('postgrad_catalog')
            ->label('Catálogo de posgrado')
            ->icon('academic-cap')
            ->group('Posgrado')
            ->defaults(['title' => 'Oferta académica'])
    );

    expect(CmsBlocks::get('postgrad_catalog')->label)->toBe('Catálogo de posgrado')
        ->and(CmsBlocks::get('postgrad_catalog')->defaults())->toBe(['title' => 'Oferta académica'])
        ->and(CmsBlocks::all())->toHaveKey('hero');
});

it('reemplaza la definición si se registra un tipo existente', function () {
    CmsBlocks::register(BlockDefinition::make('hero')->label('Portada')->icon('photo')->group('Cabeceras'));

    expect(CmsBlocks::get('hero')->label)->toBe('Portada')
        ->and(CmsBlocks::all()->where('type', 'hero'))->toHaveCount(1);
});

it('deriva la vista pública y la del editor desde el tipo', function () {
    $bloque = BlockDefinition::make('image_text_split');

    expect($bloque->view)->toBe('cms-blocks::blocks.image-text-split')
        ->and($bloque->editorView)->toBe('cms-blocks::editor.image_text_split');
});

// CA3
it('oculta del registro los tipos deshabilitados por config', function () {
    config(['cms-blocks.disabled' => ['pricing_cards', 'bento_grid']]);

    expect(CmsBlocks::all())->not->toHaveKey('pricing_cards')
        ->and(CmsBlocks::all())->not->toHaveKey('bento_grid')
        ->and(CmsBlocks::all())->toHaveKey('hero');
});

it('sigue renderizando un bloque guardado aunque su tipo esté deshabilitado', function () {
    config(['cms-blocks.disabled' => ['cta_section']]);

    expect(renderBloque('cta_section', ['title' => 'Inscripciones abiertas']))
        ->toContain('Inscripciones abiertas');
});
