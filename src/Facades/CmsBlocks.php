<?php

declare(strict_types=1);

namespace Osfermedrano\CmsBlocks\Facades;

use Illuminate\Support\Facades\Facade;
use Osfermedrano\CmsBlocks\BlockRegistry;

/**
 * @method static void register(\Osfermedrano\CmsBlocks\BlockDefinition $block)
 * @method static \Osfermedrano\CmsBlocks\BlockDefinition|null get(string $type)
 * @method static \Illuminate\Support\Collection<string, \Osfermedrano\CmsBlocks\BlockDefinition> all()
 * @method static \Illuminate\Support\Collection<string, \Illuminate\Support\Collection<string, \Osfermedrano\CmsBlocks\BlockDefinition>> grouped()
 *
 * @see BlockRegistry
 */
class CmsBlocks extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BlockRegistry::class;
    }
}
