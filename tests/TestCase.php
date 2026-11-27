<?php

namespace Osfermedrano\CmsBlocks\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Osfermedrano\CmsBlocks\CmsBlocksServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            CmsBlocksServiceProvider::class,
        ];
    }

    /**
     * Simula las vistas propias de un proyecto (override y bloques de dominio).
     */
    protected function proyectoConVista(string $nombre, string $contenido): void
    {
        $dir = sys_get_temp_dir().'/cms-blocks-proyecto-'.getmypid();
        $archivo = $dir.'/components/cms/blocks/'.$nombre.'.blade.php';
        @mkdir(dirname($archivo), 0777, true);
        file_put_contents($archivo, $contenido);

        $this->app['view']->getFinder()->prependLocation($dir);
        $this->app['view']->getFinder()->flush();
    }
}
