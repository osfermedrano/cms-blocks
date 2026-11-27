<?php

use Illuminate\Support\Facades\View;
use Osfermedrano\CmsBlocks\Facades\CmsBlocks;

// CA9
it('cada bloque del paquete tiene vista de editor', function (string $tipo) {
    expect(View::exists(CmsBlocks::get($tipo)->editorView))->toBeTrue();
})->with(fn () => BLOQUES_DEL_PAQUETE);

it('existe un único panel de ajustes visuales compartido', function () {
    expect(View::exists('cms-blocks::editor.visual-settings'))->toBeTrue();
});

it('todos los bloques usan el panel de ajustes visuales salvo el popup', function () {
    $sinPanel = CmsBlocks::all()->reject(fn ($bloque) => $bloque->hasVisualSettings)->keys()->all();

    expect($sinPanel)->toBe(['announcement_modal']);
});

it('el editor de un bloque enlaza sus campos con content del formulario Livewire', function () {
    $html = file_get_contents(__DIR__.'/../../resources/views/editor/hero.blade.php');

    expect($html)->toContain('wire:model="content.title"')
        ->toContain('wire:model="content.cta_link"');
});
