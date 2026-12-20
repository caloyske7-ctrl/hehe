<?php
namespace Lakbay\Core;

use Lakbay\Repositories\UserRepository;

final class Auth
{
    private static ?array $user = null;

    public static function user(): ?array
    {
        if (self::$user === null && isset($_SESSION['uid'])) {
            self::$user = (new UserRepository())->findById((int)$_SESSION['uid']);
        }
        return self::$user;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['uid'] = $user['id'];
        self::$user = $user;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        self::$user = null;
    }

    public static function requireLogin(): array
    {
        $u = self::user();
        if (!$u) {
            if ($_SERVER['REQUEST_METHOD'] === 'GET') $_SESSION['next'] = $_SERVER['REQUEST_URI'];
            flash('Log in to continue.', 'err');
            redirect('/login');
        }
        return $u;
    }

    public static function requireAdmin(): array
    {
        $u = self::requireLogin();
        if ($u['role'] !== 'admin') {
            http_response_code(403);
            exit('Admins only.');
        }
        return $u;
    }
}
