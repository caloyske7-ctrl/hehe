<?php
// Front controller: php -S localhost:8000 -t public
require __DIR__ . '/../bootstrap.php';

use Lakbay\Core\{Router, Csrf, View};
use Lakbay\Controllers\{FlightController, AuthController, BookingController, AdminController};

if ($_SERVER['REQUEST_METHOD'] === 'POST') Csrf::verify();

$r = new Router();
$r->add('GET',  '/',                          [FlightController::class, 'index']);
$r->add('GET',  '/login',                     [AuthController::class, 'loginForm']);
$r->add('POST', '/login',                     [AuthController::class, 'login']);
$r->add('GET',  '/register',                  [AuthController::class, 'registerForm']);
$r->add('POST', '/register',                  [AuthController::class, 'register']);
$r->add('POST', '/logout',                    [AuthController::class, 'logout']);

$r->add('GET',  '/flights',                   [FlightController::class, 'search']);
$r->add('GET',  '/flights/{id}/seats',        [BookingController::class, 'seats']);
$r->add('POST', '/book',                      [BookingController::class, 'store']);
$r->add('GET',  '/bookings/{id}',             [BookingController::class, 'confirmation']);
$r->add('GET',  '/my-bookings',               [BookingController::class, 'history']);
$r->add('POST', '/my-bookings/{id}/cancel',   [BookingController::class, 'cancel']);

$r->add('GET',  '/admin',                     [AdminController::class, 'flights']);
$r->add('GET',  '/admin/flights',             [AdminController::class, 'flights']);
$r->add('GET',  '/admin/flights/create',      [AdminController::class, 'createForm']);
$r->add('POST', '/admin/flights',             [AdminController::class, 'store']);
$r->add('GET',  '/admin/flights/{id}/edit',   [AdminController::class, 'editForm']);
$r->add('POST', '/admin/flights/{id}',        [AdminController::class, 'update']);
$r->add('POST', '/admin/flights/{id}/delete', [AdminController::class, 'delete']);
$r->add('GET',  '/admin/seats',               [AdminController::class, 'seats']);
$r->add('GET',  '/admin/bookings',            [AdminController::class, 'bookings']);
$r->add('POST', '/admin/bookings/{id}/approve', [AdminController::class, 'approveBooking']);
$r->add('POST', '/admin/bookings/{id}/deny',    [AdminController::class, 'denyBooking']);

$r->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
