<?php

declare(strict_types=1);

namespace AgenticMorf\FluxuiAvatar\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

interface AvatarStorageInterface
{
    /**
     * Get the URL of the avatar for the given model.
     */
    public function getUrl(Model $model): ?string;

    /**
     * Store the uploaded file as the avatar for the given model.
     */
    public function store(Model $model, UploadedFile $file): void;

    /**
     * Delete the avatar for the given model.
     */
    public function delete(Model $model): void;
}
