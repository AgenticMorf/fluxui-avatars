<?php

declare(strict_types=1);

use AgenticMorf\FluxuiAvatar\Adapters\LaravelDiskAdapter;
use AgenticMorf\FluxuiAvatar\Adapters\SpatieMediaLibraryAdapter;
use AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface;
use AgenticMorf\FluxuiAvatar\Livewire\AvatarManager;
use AgenticMorf\FluxuiAvatar\Support\InitialsGenerator;

arch('it will not use debugging functions')
    ->expect(['dd', 'dump', 'ray', 'var_dump', 'print_r'])
    ->not->toBeUsed();

arch('strict types are declared in all PHP files')
    ->expect('AgenticMorf\\FluxuiAvatar')
    ->toUseStrictTypes();

arch('all classes are final or abstract')
    ->expect('AgenticMorf\\FluxuiAvatar')
    ->classes()
    ->toBeFinal()
    ->ignoring([
        'AgenticMorf\\FluxuiAvatar\\Livewire\\AvatarManager',
    ]);

arch('the storage interface is implemented by both adapters')
    ->expect([
        LaravelDiskAdapter::class,
        SpatieMediaLibraryAdapter::class,
    ])
    ->toImplement(AvatarStorageInterface::class);

arch('the Livewire component uses file uploads')
    ->expect(AvatarManager::class)
    ->toUse(\Livewire\WithFileUploads::class);

arch('InitialsGenerator has no dependencies on external packages')
    ->expect(InitialsGenerator::class)
    ->not->toUse('Illuminate\\');
