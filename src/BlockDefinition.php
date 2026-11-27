<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks;

use Illuminate\Support\Str;

/**
 * Describe un tipo de bloque: cómo se llama en el panel, sus valores iniciales
 * y qué vistas usa para mostrarse y editarse.
 */
final class BlockDefinition
{
    public string $label;

    public string $icon = 'square-3-stack-3d';

    public string $group = 'Otros';

    public string $view;

    public string $editorView;

    public bool $hasVisualSettings = true;

    /** @var array<string, mixed> */
    private array $defaults = [];

    private function __construct(public readonly string $type)
    {
        $this->label = Str::headline($type);
        $this->view = 'cms-blocks::blocks.'.str_replace('_', '-', $type);
        $this->editorView = 'cms-blocks::editor.'.$type;
    }

    public static function make(string $type): self
    {
        return new self($type);
    }

    public function label(string $label): self
    {
        $this->label = $label;

        return $this;
    }

    public function icon(string $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function group(string $group): self
    {
        $this->group = $group;

        return $this;
    }

    public function view(string $view): self
    {
        $this->view = $view;

        return $this;
    }

    public function editorView(string $view): self
    {
        $this->editorView = $view;

        return $this;
    }

    public function withoutVisualSettings(): self
    {
        $this->hasVisualSettings = false;

        return $this;
    }

    /**
     * @param  array<string, mixed>|null  $defaults
     * @return ($defaults is null ? array<string, mixed> : self)
     */
    public function defaults(?array $defaults = null): array|self
    {
        if ($defaults === null) {
            return $this->defaults;
        }

        $this->defaults = $defaults;

        return $this;
    }
}
