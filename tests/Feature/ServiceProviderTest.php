<?php

declare(strict_types=1);

use AgenticMorf\FluxuiAvatar\FluxuiAvatarServiceProvider;
use AgenticMorf\FluxuiAvatar\Adapters\LaravelDiskAdapter;
use AgenticMorf\FluxuiAvatar\Adapters\SpatieMediaLibraryAdapter;
use AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface;

test('it binds the disk adapter when driver is disk', function (): void {
    config()->set('fluxui-avatar.driver', 'disk');

    $resolved = $this->app->make(AvatarStorageInterface::class);

    expect($resolved)->toBeInstanceOf(LaravelDiskAdapter::class);
});

test('it binds the spatie adapter when driver is spatie', function (): void {
    config()->set('fluxui-avatar.driver', 'spatie');

    $resolved = $this->app->make(AvatarStorageInterface::class);

    expect($resolved)->toBeInstanceOf(SpatieMediaLibraryAdapter::class);
});

test('it registers the avatar-manager Livewire component', function (): void {
    expect(\Livewire\Livewire::exists('avatar-manager'))->toBeTrue();
});

test('the view namespace fluxui-avatar is registered', function (): void {
    expect(view()->exists('fluxui-avatar::livewire.avatar-manager'))->toBeTrue();
});
