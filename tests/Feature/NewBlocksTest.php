<?php

// CA13
it('downloads lista archivos con título, descripción, enlace y tipo', function () {
    $html = renderBloque('downloads', ['title' => 'Normativa', 'items' => [
        ['title' => 'Reglamento de Doctorado', 'description' => 'Res. 966/2013-CS', 'url' => '/storage/docs/reglamento.pdf'],
        ['title' => 'Formulario Comité de Ética', 'url' => '/storage/docs/formulario.docx'],
    ]]);

    expect($html)
        ->toContain('Reglamento de Doctorado')
        ->toContain('Res. 966/2013-CS')
        ->toContain('href="/storage/docs/reglamento.pdf"')
        ->toContain('PDF')
        ->toContain('DOCX');
});

it('downloads no muestra ítems sin enlace válido', function () {
    expect(renderBloque('downloads', ['items' => [['title' => 'Roto', 'url' => 'javascript:alert(1)']]]))
        ->not->toContain('Roto');
});

// CA14
it('timeline muestra los ítems en el orden cargado', function () {
    $html = renderBloque('timeline', ['title' => 'Historia', 'items' => [
        ['date' => '1973', 'title' => 'Creación de la Facultad', 'body' => 'Primeras cohortes.'],
        ['date' => '2014', 'title' => 'Doctorado categoría A', 'body' => 'Res. CONEAU 1206/14.'],
    ]]);

    expect($html)->toContain('Creación de la Facultad')
        ->and(strpos($html, '1973'))->toBeLessThan(strpos($html, '2014'));
});

// CA15
it('video_embed arma el iframe de YouTube a partir de la URL', function (string $url) {
    expect(renderBloque('video_embed', ['url' => $url]))
        ->toContain('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ');
})->with([
    'watch' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    'corta' => 'https://youtu.be/dQw4w9WgXcQ',
    'shorts' => 'https://www.youtube.com/shorts/dQw4w9WgXcQ',
]);

it('video_embed arma el iframe de Vimeo a partir de la URL', function () {
    expect(renderBloque('video_embed', ['url' => 'https://vimeo.com/76979871']))
        ->toContain('https://player.vimeo.com/video/76979871');
});

it('video_embed ignora iframes pegados o URLs de otros sitios', function () {
    expect(renderBloque('video_embed', ['url' => '<iframe src="https://evil.test"></iframe>']))
        ->not->toContain('evil.test')
        ->and(renderBloque('video_embed', ['url' => 'https://evil.test/video/1']))
        ->not->toContain('<iframe');
});

// CA16
it('alert muestra el nivel, el texto y el enlace opcional', function (string $nivel) {
    $html = renderBloque('alert', ['level' => $nivel, 'text' => 'Inscripción abierta hasta el 31/10', 'link_text' => 'Ver más', 'link' => '/posgrado']);

    expect($html)->toContain('Inscripción abierta hasta el 31/10')
        ->toContain('data-level="'.$nivel.'"')
        ->toContain('href="/posgrado"');
})->with(['info', 'success', 'warning', 'urgent']);

it('alert usa nivel info si el nivel guardado no existe', function () {
    expect(renderBloque('alert', ['level' => 'inventado', 'text' => 'Aviso']))->toContain('data-level="info"');
});
