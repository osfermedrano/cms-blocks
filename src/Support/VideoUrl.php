<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks\Support;

/**
 * Convierte la URL pública de un video en la URL de embed. Solo YouTube y Vimeo;
 * nunca acepta iframes ni HTML pegado.
 */
final class VideoUrl
{
    public static function embed(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '' || str_contains($url, '<')) {
            return null;
        }

        if (preg_match('#^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $m) === 1) {
            return 'https://www.youtube-nocookie.com/embed/'.$m[1];
        }

        if (preg_match('#^https?://(?:www\.)?(?:player\.)?vimeo\.com/(?:video/)?(\d+)#', $url, $m) === 1) {
            return 'https://player.vimeo.com/video/'.$m[1];
        }

        return null;
    }
}
