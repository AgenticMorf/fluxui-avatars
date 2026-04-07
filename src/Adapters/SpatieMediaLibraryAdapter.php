<?php

declare(strict_types=1);

namespace AgenticMorf\FluxuiAvatar\Adapters;

use AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use RuntimeException;

final class SpatieMediaLibraryAdapter implements AvatarStorageInterface
{
    public function __construct(
        private readonly string $collectionName,
    ) {}

    public function getUrl(Model $model): ?string
    {
        $this->assertHasMedia($model);

        $url = $model->getFirstMediaUrl($this->collectionName);

        return $url !== '' ? $url : null;
    }

    public function store(Model $model, UploadedFile $file): void
    {
        $this->assertHasMedia($model);

        $model
            ->addMedia($file)
            ->toMediaCollection($this->collectionName);
    }

    public function delete(Model $model): void
    {
        $this->assertHasMedia($model);

        $model->clearMediaCollection($this->collectionName);
    }

    private function assertHasMedia(Model $model): void
    {
        $hasMediaInterface = 'Spatie\\MediaLibrary\\HasMedia';

        if (! interface_exists($hasMediaInterface)) {
            throw new RuntimeException(
                'spatie/laravel-medialibrary is not installed. Run: composer require spatie/laravel-medialibrary'
            );
        }

        if (! ($model instanceof $hasMediaInterface)) {
            throw new InvalidArgumentException(
                sprintf(
                    'Model [%s] must implement [%s] to use the Spatie Media Library adapter.',
                    $model::class,
                    $hasMediaInterface,
                )
            );
        }
    }
}
