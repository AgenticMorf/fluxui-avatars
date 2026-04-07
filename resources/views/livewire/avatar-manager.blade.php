<div>
    {{-- Current Avatar Preview --}}
    @php $authUser = auth()->user(); @endphp
    <div class="flex items-center gap-4 mb-4">
        @if ($currentAvatarUrl)
            <img
                src="{{ $currentAvatarUrl }}"
                alt="{{ __('Current avatar') }}"
                class="w-16 h-16 rounded-full object-cover ring-2 ring-gray-200 dark:ring-gray-700"
            />
        @else
            <div class="w-16 h-16 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 text-xl font-semibold">
                {{ $authUser?->name ? \AgenticMorf\FluxuiAvatar\Support\InitialsGenerator::fromName($authUser->name) : '?' }}
            </div>
        @endif

        <div>
            <p class="text-sm font-medium text-gray-900 dark:text-white">
                {{ $authUser?->name ?? __('User') }}
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400">
                @if ($currentAvatarUrl)
                    {{ __('Avatar uploaded') }}
                @else
                    {{ __('No avatar uploaded') }}
                @endif
            </p>
        </div>
    </div>

    {{-- File Upload --}}
    <flux:file-upload
        wire:model.live="photo"
        accept="image/*"
        label="{{ __('Upload avatar') }}"
    />

    {{-- Upload Progress --}}
    <div wire:loading wire:target="photo" class="mt-2">
        <flux:badge color="blue" size="sm">
            {{ __('Uploading…') }}
        </flux:badge>
    </div>

    {{-- Validation Errors --}}
    @error('photo')
        <flux:error class="mt-2">{{ $message }}</flux:error>
    @enderror

    {{-- Remove Button --}}
    @if ($currentAvatarUrl)
        <div class="mt-4">
            <flux:button
                wire:click="removePhoto"
                wire:loading.attr="disabled"
                variant="danger"
                size="sm"
            >
                {{ __('Remove avatar') }}
            </flux:button>
        </div>
    @endif
</div>
