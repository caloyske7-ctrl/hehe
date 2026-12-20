<?php
namespace Lakbay\Controllers;

use Lakbay\Core\{Auth, PasswordPolicy, View};
use Lakbay\Repositories\UserRepository;

final class AuthController
{
    public function loginForm(): void    { View::render('auth/login'); }
    public function registerForm(): void { View::render('auth/register', ['old' => []]); }

    public function login(): void
    {
        $user = (new UserRepository())->findByEmail(trim($_POST['email'] ?? ''));
        if (!$user || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            flash('Email or password is incorrect.', 'err');
            redirect('/login');
        }
        Auth::login($user);
        $next = $_SESSION['next'] ?? ($user['role'] === 'admin' ? '/admin' : '/');
        unset($_SESSION['next']);
        redirect($next);
    }

    public function register(): void
    {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $pass2 = $_POST['password_confirm'] ?? '';
        $repo  = new UserRepository();
        $policyError = PasswordPolicy::validate($pass, $name, $email);
        $error = match (true) {
            $name === ''                               => 'Enter your full name.',
            !filter_var($email, FILTER_VALIDATE_EMAIL) => 'Enter a valid email address.',
            $policyError !== null                      => $policyError,
            $pass !== $pass2                           => 'Passwords do not match.',
            $repo->findByEmail($email) !== null        => 'That email is already registered. Try logging in.',
            default                                    => null,
        };
        if ($error) {
            flash($error, 'err');
            View::render('auth/register', ['old' => compact('name', 'email')]);
            return;
        }
        Auth::login($repo->create($name, $email, $pass));
        flash('Account created. Welcome aboard!');
        $next = $_SESSION['next'] ?? '/';
        unset($_SESSION['next']);
        redirect($next);
    }

    public function logout(): void
    {
        Auth::logout();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        flash('You have been logged out.');
        redirect('/');
    }
}
