<?php
namespace Lakbay\Core;

final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . self::token() . '">';
    }

    public static function verify(): void
    {
        if (!hash_equals(self::token(), $_POST['_csrf'] ?? '')) {
            http_response_code(419);
            exit('Session expired. Go back, refresh the page and try again.');
        }
    }
}
