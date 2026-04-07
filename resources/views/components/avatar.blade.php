@php
    use AgenticMorf\FluxuiAvatar\Support\InitialsGenerator;

    // Resolve avatar URL dynamically from the authenticated user if no explicit
    // src was passed from the calling template.
    if (empty($src) && auth()->check()) {
        try {
            $avatarStorage = app(\AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface::class);
            $src = $avatarStorage->getUrl(auth()->user());
        } catch (\Throwable) {
            $src = null;
        }
    }

    // Auto-generate initials from the authenticated user's name if no src and
    // no explicit initials were passed.
    if (empty($src) && empty($initials) && auth()->check()) {
        $name = auth()->user()->name ?? '';
        $initials = InitialsGenerator::fromName((string) $name) ?: null;
    }

    // Fall back to the package default (or null for Flux UI's own fallback).
    if (empty($src) && empty($initials)) {
        $src = config('fluxui-avatar.default_avatar');
    }

    $size    ??= null;
    $shape   ??= null;
    $variant ??= null;
    $fallback ??= null;
@endphp

<flux:avatar
    {{ $attributes->merge([
        'src'      => $src      ?? null,
        'initials' => $initials ?? null,
        'size'     => $size,
        'shape'    => $shape,
        'variant'  => $variant,
        'fallback' => $fallback,
    ])->whereNotNull() }}
/>
