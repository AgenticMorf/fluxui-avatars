<?php

declare(strict_types=1);

use AgenticMorf\FluxuiAvatar\Adapters\LaravelDiskAdapter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('local');
});

function makeDiskModel(?string $avatarPath = null): Model
{
    $model = new class extends Model
    {
        protected $table = 'users';

        public ?string $avatar_path = null;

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
            return 42;
        }

        public function save(array $options = []): bool
        {
            return true;
        }
    };

    $model->avatar_path = $avatarPath;

    return $model;
}

test('it returns null when no avatar path is set', function (): void {
    $adapter = new LaravelDiskAdapter('local', 'avatars', 'avatar_path');
    $model = makeDiskModel();

    expect($adapter->getUrl($model))->toBeNull();
});

test('it returns url when an avatar path is set', function (): void {
    Storage::fake('local');
    Storage::disk('local')->put('avatars/42.jpg', 'fake-content');

    $adapter = new LaravelDiskAdapter('local', 'avatars', 'avatar_path');
    $model = makeDiskModel('avatars/42.jpg');

    expect($adapter->getUrl($model))->not->toBeNull();
});

test('it stores a file and saves the path', function (): void {
    $adapter = new LaravelDiskAdapter('local', 'avatars', 'avatar_path');
    $model = makeDiskModel();
    $file = UploadedFile::fake()->image('avatar.jpg');

    $adapter->store($model, $file);

    Storage::disk('local')->assertExists('avatars/42.jpg');
    expect($model->avatar_path)->toBe('avatars/42.jpg');
});

test('it deletes the old file when storing a new one', function (): void {
    Storage::disk('local')->put('avatars/42.png', 'old-content');
    $adapter = new LaravelDiskAdapter('local', 'avatars', 'avatar_path');
    $model = makeDiskModel('avatars/42.png');
    $file = UploadedFile::fake()->image('new_avatar.jpg');

    $adapter->store($model, $file);

    Storage::disk('local')->assertMissing('avatars/42.png');
    Storage::disk('local')->assertExists('avatars/42.jpg');
});

test('it deletes the avatar and clears the column', function (): void {
    Storage::disk('local')->put('avatars/42.jpg', 'content');
    $adapter = new LaravelDiskAdapter('local', 'avatars', 'avatar_path');
    $model = makeDiskModel('avatars/42.jpg');

    $adapter->delete($model);

    Storage::disk('local')->assertMissing('avatars/42.jpg');
    expect($model->avatar_path)->toBeNull();
});
