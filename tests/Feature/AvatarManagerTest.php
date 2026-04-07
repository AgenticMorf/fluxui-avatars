<?php

declare(strict_types=1);

use AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface;
use AgenticMorf\FluxuiAvatar\FluxuiAvatarServiceProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function (): void {
    Storage::fake('local');
});

function makeAuthUser(): Model
{
    $model = new class extends \Illuminate\Foundation\Auth\User {
        protected $table = 'users';

        public ?string $avatar_path = null;

        public string $name = 'John Doe';

        public function getAttribute($key): mixed
        {
            return $this->$key ?? null;
        }

        public function setAttribute($key, $value): static
        {
            $this->$key = $value;

            return $this;
        }

        public function getKey(): mixed
        {
            return 1;
        }

        public function save(array $options = []): bool
        {
            return true;
        }
    };

    return $model;
}

test('it mounts and resolves current avatar url', function (): void {
    $user = makeAuthUser();
    $this->actingAs($user);

    Livewire::test(\AgenticMorf\FluxuiAvatar\Livewire\AvatarManager::class)
        ->assertSet('currentAvatarUrl', null);
});

test('it renders the avatar-manager view', function (): void {
    $user = makeAuthUser();
    $this->actingAs($user);

    Livewire::test(\AgenticMorf\FluxuiAvatar\Livewire\AvatarManager::class)
        ->assertViewIs('fluxui-avatar::livewire.avatar-manager');
});

test('it validates that only images are allowed', function (): void {
    $user = makeAuthUser();
    $this->actingAs($user);

    $pdf = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

    Livewire::test(\AgenticMorf\FluxuiAvatar\Livewire\AvatarManager::class)
        ->set('photo', $pdf)
        ->assertHasErrors(['photo' => 'image']);
});

test('it validates that the file does not exceed max size', function (): void {
    config()->set('fluxui-avatar.max_file_size', 1); // 1KB limit

    $user = makeAuthUser();
    $this->actingAs($user);

    // Create a file that exceeds the 1KB limit
    $largeFile = UploadedFile::fake()->image('avatar.jpg')->size(10);

    Livewire::test(\AgenticMorf\FluxuiAvatar\Livewire\AvatarManager::class)
        ->set('photo', $largeFile)
        ->assertHasErrors(['photo' => 'max']);
});

test('it calls store on the storage interface when a valid photo is uploaded', function (): void {
    $user = makeAuthUser();
    $this->actingAs($user);

    $mockStorage = Mockery::mock(AvatarStorageInterface::class);
    $mockStorage->shouldReceive('getUrl')->andReturn(null);
    $mockStorage->shouldReceive('store')->once();

    $this->app->instance(AvatarStorageInterface::class, $mockStorage);

    $image = UploadedFile::fake()->image('avatar.jpg', 100, 100)->size(100);

    Livewire::test(\AgenticMorf\FluxuiAvatar\Livewire\AvatarManager::class)
        ->set('photo', $image)
        ->assertHasNoErrors(['photo']);
});

test('it calls delete on removePhoto', function (): void {
    $user = makeAuthUser();
    $this->actingAs($user);

    $mockStorage = Mockery::mock(AvatarStorageInterface::class);
    $mockStorage->shouldReceive('getUrl')->andReturn('https://example.com/avatar.jpg');
    $mockStorage->shouldReceive('delete')->once();

    $this->app->instance(AvatarStorageInterface::class, $mockStorage);

    Livewire::test(\AgenticMorf\FluxuiAvatar\Livewire\AvatarManager::class)
        ->call('removePhoto')
        ->assertSet('currentAvatarUrl', null);
});
