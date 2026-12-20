<?php
namespace Lakbay\Core;

final class PasswordPolicy
{
    public const MIN_LENGTH = 12;
    public const MAX_LENGTH = 72; // bcrypt only uses the first 72 bytes

    private const COMMON = [
        'password', 'password1', 'password123', 'passw0rd', 'p@ssw0rd',
        '123456', '12345678', '123456789', '1234567890', 'qwerty', 'qwerty123',
        'letmein', 'welcome', 'welcome1', 'iloveyou', 'admin', 'admin123',
        'abc123', 'monkey', 'dragon', 'football', 'baseball', 'sunshine',
    ];

    /** Returns an error message, or null when the password passes the policy. */
    public static function validate(string $password, string $name = '', string $email = ''): ?string
    {
        if (mb_strlen($password) < self::MIN_LENGTH) {
            return 'Password must be at least ' . self::MIN_LENGTH . ' characters long.';
        }
        if (strlen($password) > self::MAX_LENGTH) {
            return 'Password is too long (max ' . self::MAX_LENGTH . ' characters).';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            return 'Password must include an uppercase letter.';
        }
        if (!preg_match('/[a-z]/', $password)) {
            return 'Password must include a lowercase letter.';
        }
        if (!preg_match('/\d/', $password)) {
            return 'Password must include a number.';
        }
        if (!preg_match('/[^A-Za-z0-9\s]/', $password)) {
            return 'Password must include a special character (e.g. ! @ # $ %).';
        }
        if (in_array(mb_strtolower($password), self::COMMON, true)) {
            return 'That password is too common. Choose something harder to guess.';
        }
        if (self::contains($password, $name) || self::contains($password, self::emailName($email))) {
            return 'Password must not contain your name or email address.';
        }
        return null;
    }

    /** @return list<string> The rules shown on the registration form. */
    public static function rules(): array
    {
        return [
            'At least ' . self::MIN_LENGTH . ' characters',
            'Uppercase and lowercase letters',
            'At least one number',
            'At least one special character (e.g. ! @ # $ %)',
            'Not your name or email address',
        ];
    }

    private static function contains(string $password, string $value): bool
    {
        $value = trim(mb_strtolower($value));
        return mb_strlen($value) >= 3 && str_contains(mb_strtolower($password), $value);
    }

    private static function emailName(string $email): string
    {
        return strstr($email, '@', true) ?: '';
    }
}
