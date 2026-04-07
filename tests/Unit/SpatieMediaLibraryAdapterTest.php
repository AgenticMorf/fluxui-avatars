<?php

declare(strict_types=1);

use AgenticMorf\FluxuiAvatar\Adapters\SpatieMediaLibraryAdapter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

test('it throws a RuntimeException when spatie/laravel-medialibrary is not installed', function (): void {
    $adapter = new SpatieMediaLibraryAdapter('avatars');
    $model = new class extends Model {};

    // If Spatie IS installed, expect an InvalidArgumentException instead
    if (interface_exists('Spatie\\MediaLibrary\\HasMedia')) {
        expect(fn () => $adapter->getUrl($model))
            ->toThrow(\InvalidArgumentException::class);
    } else {
        expect(fn () => $adapter->getUrl($model))
            ->toThrow(\RuntimeException::class);
    }
})->skip(fn () => false, 'Always run — checks correct exception type');

test('it throws InvalidArgumentException when model does not implement HasMedia', function (): void {
    if (! interface_exists('Spatie\\MediaLibrary\\HasMedia')) {
        $this->markTestSkipped('spatie/laravel-medialibrary is not installed.');
    }

    $adapter = new SpatieMediaLibraryAdapter('avatars');
    $model = new class extends Model {};

    expect(fn () => $adapter->getUrl($model))
        ->toThrow(\InvalidArgumentException::class);
});

test('it returns null when no media exists', function (): void {
    if (! interface_exists('Spatie\\MediaLibrary\\HasMedia')) {
        $this->markTestSkipped('spatie/laravel-medialibrary is not installed.');
    }

    /** @var class-string<\Spatie\MediaLibrary\HasMedia> $hasMedia */
    $hasMedia = 'Spatie\\MediaLibrary\\HasMedia';

    $adapter = new SpatieMediaLibraryAdapter('avatars');

    $model = new class extends Model implements \Spatie\MediaLibrary\HasMedia {
        use \Spatie\MediaLibrary\InteractsWithMedia;

        public function getFirstMediaUrl(string $collectionName = 'default', string $conversionName = ''): string
        {
            return '';
        }

        public function clearMediaCollection(string $collectionName = 'default'): static
        {
            return $this;
        }
    };

    expect($adapter->getUrl($model))->toBeNull();
});

test('it returns a url when media exists', function (): void {
    if (! interface_exists('Spatie\\MediaLibrary\\HasMedia')) {
        $this->markTestSkipped('spatie/laravel-medialibrary is not installed.');
    }

    $adapter = new SpatieMediaLibraryAdapter('avatars');

    $model = new class extends Model implements \Spatie\MediaLibrary\HasMedia {
        use \Spatie\MediaLibrary\InteractsWithMedia;

        public function getFirstMediaUrl(string $collectionName = 'default', string $conversionName = ''): string
        {
            return 'https://example.com/avatars/user.jpg';
        }

        public function clearMediaCollection(string $collectionName = 'default'): static
        {
            return $this;
        }
    };

    expect($adapter->getUrl($model))->toBe('https://example.com/avatars/user.jpg');
});

test('it calls clearMediaCollection on delete', function (): void {
    if (! interface_exists('Spatie\\MediaLibrary\\HasMedia')) {
        $this->markTestSkipped('spatie/laravel-medialibrary is not installed.');
    }

    $cleared = false;

    $model = new class ($cleared) extends Model implements \Spatie\MediaLibrary\HasMedia {
        use \Spatie\MediaLibrary\InteractsWithMedia;

        public function __construct(public bool &$cleared)
        {
            parent::__construct();
        }

        public function getFirstMediaUrl(string $collectionName = 'default', string $conversionName = ''): string
        {
            return '';
        }

        public function clearMediaCollection(string $collectionName = 'default'): static
        {
            $this->cleared = true;

            return $this;
        }
    };

    $adapter = new SpatieMediaLibraryAdapter('avatars');
    $adapter->delete($model);

    expect($cleared)->toBeTrue();
});
