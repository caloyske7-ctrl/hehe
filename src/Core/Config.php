<?php
namespace Lakbay\Core;

final class Config
{
    private static ?array $data = null;

    public static function get(string $key): mixed
    {
        self::$data ??= require BASE_PATH . '/config/config.php';
        return self::$data[$key] ?? null;
    }
}
