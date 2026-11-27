<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks;

use Illuminate\Support\Collection;

final class BlockRegistry
{
    /** @var array<string, BlockDefinition> */
    private array $blocks = [];

    public function register(BlockDefinition $block): void
    {
        $this->blocks[$block->type] = $block;
    }

    /**
     * Definición del tipo, aunque esté deshabilitado: el contenido ya guardado debe seguir renderizando.
     */
    public function get(string $type): ?BlockDefinition
    {
        return $this->blocks[$type] ?? null;
    }

    /**
     * Bloques disponibles para agregar (sin los deshabilitados por config).
     *
     * @return Collection<string, BlockDefinition>
     */
    public function all(): Collection
    {
        /** @var array<int, string> $disabled */
        $disabled = (array) config('cms-blocks.disabled', []);

        return collect($this->blocks)->except($disabled);
    }

    /**
     * @return Collection<string, Collection<string, BlockDefinition>>
     */
    public function grouped(): Collection
    {
        return $this->all()->groupBy(fn (BlockDefinition $b) => $b->group, preserveKeys: true);
    }
}
