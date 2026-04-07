<?php

declare(strict_types=1);

namespace AgenticMorf\FluxuiAvatar;

use AgenticMorf\FluxuiAvatar\Adapters\LaravelDiskAdapter;
use AgenticMorf\FluxuiAvatar\Adapters\SpatieMediaLibraryAdapter;
use AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface;
use AgenticMorf\FluxuiAvatar\Livewire\AvatarManager;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\Factory as ViewFactory;
use Livewire\Livewire;

final class FluxuiAvatarServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/fluxui-avatar.php',
            'fluxui-avatar'
        );

        $this->app->bind(AvatarStorageInterface::class, function (): AvatarStorageInterface {
            /** @var string $driver */
            $driver = config('fluxui-avatar.driver', 'disk');

            return match ($driver) {
                'spatie' => new SpatieMediaLibraryAdapter(
                    collectionName: config()->string('fluxui-avatar.spatie_collection_name', 'avatars'),
                ),
                default => new LaravelDiskAdapter(
                    disk: config()->string('fluxui-avatar.disk', 'public'),
                    directory: config()->string('fluxui-avatar.directory', 'avatars'),
                    column: config()->string('fluxui-avatar.column', 'avatar_path'),
                ),
            };
        });
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'fluxui-avatar');

        $this->overloadFluxViews();

        $this->registerLivewireComponents();

        if ($this->app->runningInConsole()) {
            $this->publishAssets();
        }
    }

    /**
     * Shadow the Flux UI `flux::avatar` component so that our package's
     * avatar.blade.php is resolved first, giving us dynamic avatar URL support
     * without requiring the user to publish vendor files.
     */
    private function overloadFluxViews(): void
    {
        /** @var ViewFactory $viewFactory */
        $viewFactory = $this->app->make('view');

        // Prepend our views directory so it is checked before the original
        // flux namespace registered by the Flux UI package itself.
        $viewFactory->prependNamespace('flux', __DIR__.'/../resources/views/components');
    }

    private function registerLivewireComponents(): void
    {
        if (class_exists(Livewire::class)) {
            Livewire::component('avatar-manager', AvatarManager::class);
        }
    }

    private function publishAssets(): void
    {
        $this->publishes([
            __DIR__.'/../config/fluxui-avatar.php' => config_path('fluxui-avatar.php'),
        ], 'fluxui-avatar-config');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/fluxui-avatar'),
        ], 'fluxui-avatar-views');
    }
}
