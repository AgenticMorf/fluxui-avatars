<?php

declare(strict_types=1);

namespace AgenticMorf\FluxuiAvatar\Tests;

use AgenticMorf\FluxuiAvatar\FluxuiAvatarServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            FluxuiAvatarServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        $app['config']->set('fluxui-avatar.driver', 'disk');
        $app['config']->set('fluxui-avatar.disk', 'local');
        $app['config']->set('fluxui-avatar.directory', 'avatars');
        $app['config']->set('fluxui-avatar.column', 'avatar_path');
        $app['config']->set('filesystems.disks.local.root', storage_path('app'));
    }
}
