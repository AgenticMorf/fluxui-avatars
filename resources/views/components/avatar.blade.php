@props([
    'iconVariant' => 'solid',
    'initials' => null,
    'tooltip' => null,
    'circle' => null,
    'color' => null,
    'badge' => null,
    'name' => null,
    'icon' => null,
    'size' => 'md',
    'src' => null,
    'href' => null,
    'alt' => null,
    'as' => 'div',
    'shape' => null,
])

@php
    use AgenticMorf\FluxuiAvatar\Support\InitialsGenerator;
    use Illuminate\Database\Eloquent\Model;

    $iconVariant ??= $attributes->pluck('icon:variant');

    if ($circle === null && $shape !== null) {
        $circle = match ($shape) {
            'circle' => true,
            'square' => false,
            default => null,
        };
    }

    // Resolve avatar URL dynamically from the authenticated user if no explicit
    // src was passed from the calling template.
    if (empty($src) && auth()->check()) {
        $user = auth()->user();

        if ($user instanceof Model) {
            try {
                $avatarStorage = app(\AgenticMorf\FluxuiAvatar\Contracts\AvatarStorageInterface::class);
                $src = $avatarStorage->getUrl($user);
            } catch (\Throwable) {
                $src = null;
            }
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
@endphp

{{-- Delegate to Flux's real avatar view. Using <flux:avatar> here would resolve
     to this same prepended view and recurse infinitely. The vendor template lives
     at stubs/resources/views/flux/avatar/index.blade.php (flux::avatar.index). --}}
@include('flux::avatar.index', [
    'attributes' => $attributes,
    'iconVariant' => $iconVariant,
    'initials' => $initials,
    'tooltip' => $tooltip,
    'circle' => $circle,
    'color' => $color,
    'badge' => $badge,
    'name' => $name,
    'icon' => $icon,
    'size' => $size,
    'src' => $src,
    'href' => $href,
    'alt' => $alt,
    'as' => $as,
    'slot' => $slot,
])
