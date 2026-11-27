<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks\Support;

final class SafeUrl
{
    /**
     * Acepta http(s), rutas relativas, anclas, mailto: y tel:. Cualquier otro esquema devuelve null.
     */
    public static function clean(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return null;
        }

        return preg_match('#^(https?://|/(?!/)|\#|mailto:|tel:)#i', $url) === 1 ? $url : null;
    }

    public static function isExternal(?string $url): bool
    {
        $url = self::clean($url);

        if ($url === null || preg_match('#^https?://#i', $url) !== 1) {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);
        $own = app()->bound('request') ? request()->getHost() : null;

        return $host !== null && $host !== $own;
    }

    /**
     * Atributos listos para un <a>: href seguro (o "#") y pestaña nueva si es externo.
     */
    public static function attributes(?string $url): string
    {
        $safe = self::clean($url) ?? '#';
        $attrs = 'href="'.e($safe).'"';

        if (self::isExternal($safe)) {
            $attrs .= ' target="_blank" rel="noopener noreferrer"';
        }

        return $attrs;
    }
}
