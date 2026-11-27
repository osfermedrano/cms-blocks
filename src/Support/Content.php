<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks\Support;

final class Content
{
    /**
     * Lista guardada en el contenido de un bloque. Tolera claves faltantes y listas
     * guardadas como JSON en texto (contenido viejo); nunca rompe la página.
     *
     * @param  array<string, mixed>  $content
     * @return array<int, array<string, mixed>>
     */
    public static function list(array $content, string $key): array
    {
        $value = $content[$key] ?? [];

        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        return is_array($value) ? array_values(array_filter($value, 'is_array')) : [];
    }
}
