<?php

declare(strict_types=1);

namespace AgenticMorf\FluxuiAvatar\Adapters;

use AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class LaravelDiskAdapter implements AvatarStorageInterface
{
    public function __construct(
        private readonly string $disk,
        private readonly string $directory,
        private readonly string $column,
    ) {}

    public function getUrl(Model $model): ?string
    {
        /** @var string|null $path */
        $path = $model->getAttribute($this->column);

        if (empty($path)) {
            return null;
        }

        return Storage::disk($this->disk)->url($path);
    }

    public function store(Model $model, UploadedFile $file): void
    {
        $this->deleteOldFile($model);

        $extension = $file->getClientOriginalExtension();
        /** @var int|string $key */
        $key = $model->getKey();
        $filename = $key.'.'.$extension;
        $path = $file->storeAs($this->directory, $filename, ['disk' => $this->disk]);

        $model->setAttribute($this->column, $path);
        $model->save();
    }

    public function delete(Model $model): void
    {
        $this->deleteOldFile($model);

        $model->setAttribute($this->column, null);
        $model->save();
    }

    private function deleteOldFile(Model $model): void
    {
        /** @var string|null $oldPath */
        $oldPath = $model->getAttribute($this->column);

        if (! empty($oldPath) && Storage::disk($this->disk)->exists($oldPath)) {
            Storage::disk($this->disk)->delete($oldPath);
        }
    }
}
