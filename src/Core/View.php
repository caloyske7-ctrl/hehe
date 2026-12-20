<?php
namespace Lakbay\Core;

final class View
{
    public static function render(string $view, array $data = []): void
    {
        $user = Auth::user();
        $content = self::partial($view, $data + ['user' => $user]);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require BASE_PATH . '/views/layout.php';
    }

    public static function partial(string $view, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require BASE_PATH . "/views/$view.php";
        return ob_get_clean();
    }
}
