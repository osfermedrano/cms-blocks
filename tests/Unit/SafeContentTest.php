<?php

use Osfermedrano\CmsBlocks\Support\SafeHtml;
use Osfermedrano\CmsBlocks\Support\SafeUrl;

// CA11
it('conserva el formato básico del editor y quita scripts y eventos', function () {
    expect(SafeHtml::clean('<p onclick="x()"><strong>Requisitos</strong></p><script>alert(1)</script>'))
        ->toBe('<p><strong>Requisitos</strong></p>');
});

it('quita enlaces javascript del HTML enriquecido', function () {
    expect(SafeHtml::clean('<a href="javascript:alert(1)">malo</a>'))->toBe('<a>malo</a>');
});

it('los bloques con texto enriquecido no dejan pasar scripts', function (string $tipo, array $contenido) {
    expect(renderBloque($tipo, $contenido))
        ->not->toContain('<script>')
        ->not->toContain('onerror=');
})->with([
    'text_content' => ['text_content', ['title' => 'T', 'body' => '<p>Hola</p><script>alert(1)</script><img src=x onerror=y>']],
    'image_text_split' => ['image_text_split', ['title' => 'T', 'body' => '<p>Hola</p><script>alert(1)</script>']],
    'accordion_faq' => ['accordion_faq', ['title' => 'T', 'items' => [['question' => 'P', 'answer' => '<p>R</p><script>alert(1)</script>']]]],
    'sticky_scroll' => ['sticky_scroll', ['title' => 'T', 'items' => [['title' => 'A', 'body' => '<p>B</p><script>alert(1)</script>']]]],
]);

// CA12
it('acepta solo enlaces seguros', function (string $url, ?string $esperado) {
    expect(SafeUrl::clean($url))->toBe($esperado);
})->with([
    'https' => ['https://jornadas.vet.unne.edu.ar', 'https://jornadas.vet.unne.edu.ar'],
    'relativa' => ['/posgrado', '/posgrado'],
    'ancla' => ['#inscripcion', '#inscripcion'],
    'mailto' => ['mailto:posgrado@vet.unne.edu.ar', 'mailto:posgrado@vet.unne.edu.ar'],
    'tel' => ['tel:+543794425753', 'tel:+543794425753'],
    'javascript' => ['javascript:alert(1)', null],
    'javascript con espacios' => ['  JavaScript:alert(1)', null],
    'data' => ['data:text/html,<script>', null],
]);

it('abre los enlaces externos de botones en pestaña nueva', function () {
    expect(renderBloque('cta_section', ['title' => 'T', 'cta_text' => 'Ir', 'cta_link' => 'https://jornadas.vet.unne.edu.ar']))
        ->toContain('target="_blank"')
        ->toContain('rel="noopener noreferrer"');
});

it('no renderiza un botón con enlace javascript', function () {
    expect(renderBloque('cta_section', ['title' => 'T', 'cta_text' => 'Ir', 'cta_link' => 'javascript:alert(1)']))
        ->not->toContain('javascript:');
});
