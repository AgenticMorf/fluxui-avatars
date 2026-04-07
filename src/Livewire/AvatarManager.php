<?php

declare(strict_types=1);

namespace AgenticMorf\FluxuiAvatar\Livewire;

use AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

final class AvatarManager extends Component
{
    use WithFileUploads;

    #[Validate]
    public mixed $photo = null;

    public ?string $currentAvatarUrl = null;

    protected AvatarStorageInterface $storage;

    public function boot(AvatarStorageInterface $storage): void
    {
        $this->storage = $storage;
    }

    public function mount(): void
    {
        $user = $this->getAuthenticatedUser();

        if ($user instanceof Model) {
            $this->currentAvatarUrl = $this->storage->getUrl($user);
        }
    }

    public function updatedPhoto(): void
    {
        $this->validateOnly('photo');

        $user = $this->getAuthenticatedUser();

        if (! ($user instanceof Model)) {
            return;
        }

        /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file */
        $file = $this->photo;
        $uploadedFile = $file->getRealPath() !== false
            ? new \Illuminate\Http\UploadedFile(
                $file->getRealPath(),
                $file->getClientOriginalName(),
                $file->getMimeType(),
            )
            : null;

        if ($uploadedFile === null) {
            return;
        }

        $this->storage->store($user, $uploadedFile);
        $this->currentAvatarUrl = $this->storage->getUrl($user);
        $this->photo = null;
    }

    public function removePhoto(): void
    {
        $user = $this->getAuthenticatedUser();

        if (! ($user instanceof Model)) {
            return;
        }

        $this->storage->delete($user);
        $this->currentAvatarUrl = null;
        $this->photo = null;
    }

    /** @return array<string, array<string>> */
    protected function rules(): array
    {
        /** @var int $maxSize */
        $maxSize = config('fluxui-avatar.max_file_size', 2048);

        /** @var array<string> $acceptedTypes */
        $acceptedTypes = config('fluxui-avatar.accepted_types', ['jpg', 'jpeg', 'png', 'webp']);

        return [
            'photo' => [
                'required',
                'image',
                'mimes:'.implode(',', $acceptedTypes),
                'max:'.$maxSize,
            ],
        ];
    }

    public function render(): \Illuminate\View\View
    {
        return view('fluxui-avatar::livewire.avatar-manager');
    }

    private function getAuthenticatedUser(): Authenticatable|null
    {
        return Auth::user();
    }
}
