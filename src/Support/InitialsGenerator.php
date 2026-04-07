<?php

declare(strict_types=1);

namespace AgenticMorf\FluxuiAvatar\Support;

final class InitialsGenerator
{
    /**
     * Generate initials from a full name.
     *
     * - "John Doe" → "JD"
     * - "Alice" → "A"
     * - "John Michael Doe" → "JD" (first and last only)
     */
    public static function fromName(string $name): string
    {
        $name = trim($name);

        if ($name === '') {
            return '';
        }

        $words = preg_split('/\s+/', $name);

        if ($words === false || count($words) === 0) {
            return '';
        }

        if (count($words) === 1) {
            return mb_strtoupper(mb_substr($words[0], 0, 1));
        }

        $first = mb_strtoupper(mb_substr($words[0], 0, 1));
        $last = mb_strtoupper(mb_substr($words[count($words) - 1], 0, 1));

        return $first.$last;
    }
}
