<?php

// CA8: los colores de marca salen de variables CSS, nunca de la paleta fija de Tailwind.
it('ningún bloque usa colores de marca fijos de Tailwind', function () {
    $prohibidos = '/\b(?:bg|text|border|from|via|to|ring|shadow|fill|stroke)-(?:indigo|violet|purple|fuchsia|pink|rose|emerald|teal|cyan|sky|blue|lime|green|orange|amber|yellow|red)-\d{2,3}\b/';
    $infracciones = [];

    foreach (glob(__DIR__.'/../../resources/views/blocks/*.blade.php') as $archivo) {
        if (preg_match_all($prohibidos, file_get_contents($archivo), $m)) {
            $infracciones[basename($archivo)] = array_values(array_unique($m[0]));
        }
    }

    expect($infracciones)->toBe([]);
});

it('existe al menos un archivo de bloque para revisar', function () {
    expect(glob(__DIR__.'/../../resources/views/blocks/*.blade.php'))->not->toBeEmpty();
});
