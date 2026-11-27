<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks;

/**
 * Contrato de ajustes visuales que comparten todos los bloques.
 */
final class VisualSettings
{
    /**
     * @return array{padding: string, background: string, animation: string, delay: int, is_inverted: bool, custom_bg_color: string, custom_text_color: string, custom_subtitle_color: string}
     */
    public static function defaults(): array
    {
        return [
            'padding' => 'py-16',
            'background' => 'bg-white',
            'animation' => 'fade-in',
            'delay' => 0,
            'is_inverted' => false,
            'custom_bg_color' => '',
            'custom_text_color' => '',
            'custom_subtitle_color' => '',
        ];
    }

    /**
     * Devuelve el color solo si es hexadecimal (#rgb, #rrggbb o #rrggbbaa); evita inyectar CSS en style="".
     */
    public static function color(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value) === 1
            ? $value
            : null;
    }

    public static function background(?string $value, string $default = 'bg-white'): string
    {
        $value = $value ?: $default;

        return $value === 'bg-mesh'
            ? 'bg-linear-to-br from-primary/10 via-white to-secondary/10 animate-mesh'
            : $value;
    }
}
