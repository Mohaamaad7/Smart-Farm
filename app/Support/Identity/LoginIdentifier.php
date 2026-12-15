<?php

declare(strict_types=1);

namespace App\Support\Identity;

/**
 * Resolves a single "login" input into the user column it refers to.
 *
 *  - contains "@"                     → email (lower-cased)
 *  - digits (Arabic or Latin), +, spaces, dashes, 8+ digits → phone (normalised)
 *  - anything else                    → username (lower-cased)
 */
final readonly class LoginIdentifier
{
    private function __construct(
        public string $column,
        public string $value,
    ) {}

    public static function resolve(string $input): self
    {
        $input = trim($input);

        if (str_contains($input, '@')) {
            return new self('email', mb_strtolower($input));
        }

        $phone = self::normalizePhone($input);
        if ($phone !== null) {
            return new self('phone', $phone);
        }

        return new self('username', self::normalizeUsername($input));
    }

    public static function normalizeUsername(string $username): string
    {
        return mb_strtolower(trim($username));
    }

    /**
     * Converts Arabic-Indic / Persian digits to Latin and strips separators.
     * Returns null when the input is not phone-shaped.
     */
    public static function normalizePhone(string $input): ?string
    {
        $latin = strtr($input, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        ]);

        if (preg_match('/^\+?[\d\s\-()]+$/', $latin) !== 1) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $latin) ?? '';

        if (strlen($digits) < 8) {
            return null;
        }

        return (str_starts_with(trim($latin), '+') ? '+' : '').$digits;
    }
}
