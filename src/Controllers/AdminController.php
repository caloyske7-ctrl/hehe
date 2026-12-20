<?php
declare(strict_types=1);

namespace Lakbay\Controllers;

use Lakbay\Core\{Auth, View};
use Lakbay\Repositories\{BookingRepository, FlightRepository};
use Lakbay\Services\{BookingException, BookingService, SeatLayout};

final class AdminController
{
    private FlightRepository $flights;

    public function __construct()
    {
        Auth::requireAdmin();
        $this->flights = new FlightRepository();
    }

    public function flights(): void
    {
        View::render('admin/flights', ['flights' => $this->flights->all(), 'capacity' => SeatLayout::total()]);
    }

    public function createForm(): void
    {
        View::render('admin/flight_form', ['f' => ['id' => null, 'origin' => 'Cebu', 'destination' => 'Siargao', 'departure_at' => '', 'price' => 2000, 'business_price' => 3500]]);
    }

    public function editForm(string $id): void
    {
        $f = $this->flights->find((int)$id) ?? $this->missing();
        View::render('admin/flight_form', ['f' => $f]);
    }

    public function store(): void { $this->persist(null); }
    public function update(string $id): void { $this->persist((int)$id); }

    public function delete(string $id): void
    {
        $this->flights->delete((int)$id);
        flash('Flight deleted. Its bookings were removed as well.');
        redirect('/admin/flights');
    }

    public function seats(): void
    {
        $all = $this->flights->all();
        $fid = (int)($_GET['flight'] ?? ($all[0]['id'] ?? 0));
        $flight = $fid ? $this->flights->find($fid) : null;
        View::render('admin/seats', [
            'all' => $all, 'flight' => $flight,
            'taken' => $flight ? $this->flights->takenSeats($fid) : [],
            'reservations' => $flight ? $this->flights->seatReservations($fid) : [],
            'capacity' => SeatLayout::total(),
        ]);
    }

    public function bookings(): void
    {
        View::render('admin/bookings', ['bookings' => (new BookingRepository())->all()]);
    }

    public function approveBooking(string $id): void
    {
        try {
            (new BookingService())->approve((int)$id);
            flash('Booking approved.');
        } catch (BookingException $e) {
            flash($e->getMessage(), 'err');
        }
        redirect('/admin/bookings');
    }

    public function denyBooking(string $id): void
    {
        try {
            (new BookingService())->deny((int)$id);
            flash('Booking denied and seats released.');
        } catch (BookingException $e) {
            flash($e->getMessage(), 'err');
        }
        redirect('/admin/bookings');
    }

    private function persist(?int $id): void
    {
        $o = $_POST['origin'] ?? ''; $d = $_POST['destination'] ?? '';
        $dep = str_replace('T', ' ', $_POST['departure_at'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $biz = (float)($_POST['business_price'] ?? 0);
        $error = match (true) {
            !in_array($o, cities(), true) || !in_array($d, cities(), true) => 'Choose valid cities.',
            $o === $d                                                      => 'Origin and destination must be different.',
            $dep === '' || strtotime($dep) === false                       => 'Enter a valid departure date and time.',
            $price <= 0                                                    => 'Economy price must be greater than zero.',
            $biz <= 0                                                      => 'Business class price must be greater than zero.',
            $biz < $price                                                  => 'Business class price should be higher than economy price.',
            default                                                        => null,
        };
        if ($error) {
            flash($error, 'err');
            View::render('admin/flight_form', ['f' => ['id' => $id, 'origin' => $o, 'destination' => $d, 'departure_at' => $dep, 'price' => $price, 'business_price' => $biz]]);
            return;
        }
        $this->flights->save($id, $o, $d, $dep, $price, $biz);
        flash($id ? 'Flight updated.' : 'Flight added.');
        redirect('/admin/flights');
    }

    private function missing(): never { flash('Flight not found.', 'err'); redirect('/admin/flights'); }
}
