<?php

declare(strict_types=1);

use AgenticMorf\FluxuiAvatar\Support\InitialsGenerator;

test('it generates initials from a full name', function (): void {
    expect(InitialsGenerator::fromName('John Doe'))->toBe('JD');
});

test('it generates a single initial from a single name', function (): void {
    expect(InitialsGenerator::fromName('Alice'))->toBe('A');
});

test('it uses only first and last word for multi-word names', function (): void {
    expect(InitialsGenerator::fromName('John Michael Doe'))->toBe('JD');
});

test('it returns an empty string for an empty name', function (): void {
    expect(InitialsGenerator::fromName(''))->toBe('');
});

test('it handles names with extra whitespace', function (): void {
    expect(InitialsGenerator::fromName('  Jane   Smith  '))->toBe('JS');
});

test('it returns uppercase initials', function (): void {
    expect(InitialsGenerator::fromName('john doe'))->toBe('JD');
});
