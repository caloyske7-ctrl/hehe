<?php
namespace Lakbay\Controllers;

use Lakbay\Core\{Auth, View};
use Lakbay\Repositories\{BookingRepository, FlightRepository};
use Lakbay\Services\{BookingService, BookingException};

final class BookingController
{
    public function seats(string $id): void
    {
        $user = Auth::requireLogin();
        $repo = new FlightRepository();
        $flight = $repo->find((int)$id);
        if (!$flight) { flash('Flight not found.', 'err'); redirect('/'); }
        View::render('booking/seats', ['flight' => $flight, 'taken' => $repo->takenSeats((int)$id), 'user' => $user]);
    }

    public function store(): void
    {
        $user = Auth::requireLogin();
        $flightId = (int)($_POST['flight_id'] ?? 0);
        try {
            $bid = (new BookingService())->book($user['id'], $flightId, $_POST['passenger'] ?? '', (array)($_POST['seats'] ?? []));
            flash('Booking request submitted! Wait for admin approval.');
            redirect("/bookings/$bid");
        } catch (BookingException $e) {
            flash($e->getMessage(), 'err');
            redirect("/flights/$flightId/seats");
        }
    }

    public function confirmation(string $id): void
    {
        $user = Auth::requireLogin();
        $b = (new BookingRepository())->find((int)$id);
        if (!$b || ((int)$b['user_id'] !== $user['id'] && $user['role'] !== 'admin')) {
            flash('Booking not found.', 'err');
            redirect('/my-bookings');
        }
        View::render('booking/confirm', ['b' => $b]);
    }

    public function history(): void
    {
        $user = Auth::requireLogin();
        View::render('booking/history', ['bookings' => (new BookingRepository())->forUser($user['id'])]);
    }

    public function cancel(string $id): void
    {
        $user = Auth::requireLogin();
        try {
            (new BookingService())->cancel((int)$id, $user['id']);
            flash('Booking cancelled. Your seats have been released.');
        } catch (BookingException $e) {
            flash($e->getMessage(), 'err');
        }
        redirect('/my-bookings');
    }
}
