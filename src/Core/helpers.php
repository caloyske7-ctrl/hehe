<?php
use Lakbay\Core\Config;

function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money(mixed $n): string { return '₱' . number_format((float)$n, 0); }
function fdate(string $ts): string { return date('D, M j, Y · g:i A', strtotime($ts)); }
function redirect(string $path): never { header('Location: ' . $path); exit; }
function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'] = [$type, $msg]; }
function cities(): array { return Config::get('cities'); }
