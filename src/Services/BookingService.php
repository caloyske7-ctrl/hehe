<?php
namespace Lakbay\Services;

use Lakbay\Core\Database;
use Lakbay\Repositories\{BookingRepository, FlightRepository};
use PDO;
use PDOException;

final class BookingService
{
    private PDO $db;
    private FlightRepository $flights;
    private BookingRepository $bookings;

    public function __construct()
    {
        $this->db       = Database::pdo();
        $this->flights  = new FlightRepository();
        $this->bookings = new BookingRepository();
    }

    /** @param string[] $seats  @return int new booking id */
    public function book(int $userId, int $flightId, string $passenger, array $seats): int
    {
        $passenger = trim($passenger);
        $seats = array_values(array_unique(array_map('strtoupper', $seats)));
        $flight = $this->flights->find($flightId);

        if (!$flight || strtotime($flight['departure_at']) < time()) throw new BookingException('This flight is no longer available.');
        if ($passenger === '')                                        throw new BookingException('Enter the passenger name.');
        if (!$seats || count($seats) > SeatLayout::max())             throw new BookingException('Select 1 to ' . SeatLayout::max() . ' seats.');
        foreach ($seats as $s) if (!SeatLayout::isValid($s))          throw new BookingException("Seat $s does not exist.");

        $bizPrice = (float)($flight['business_price'] ?? 0) > 0 ? (float)$flight['business_price'] : (float)$flight['price'];
        $total = SeatLayout::totalFor($seats, (float)$flight['price'], $bizPrice);

        $this->db->beginTransaction();
        try {
            $id = $this->bookings->create($this->reference(), $userId, $flightId, $passenger, $total);
            foreach ($seats as $s) $this->bookings->addSeat($id, $flightId, $s);   // unique index blocks double-booking
            $this->db->commit();
            return $id;
        } catch (PDOException $e) {
            $this->db->rollBack();
            if ($e->getCode() === '23505') throw new BookingException('Sorry, one of those seats was just taken. Please pick another.');
            throw $e;
        }
    }

    public function cancel(int $bookingId, int $userId): void
    {
        $b = $this->bookings->find($bookingId);
        if (!$b || (int)$b['user_id'] !== $userId) throw new BookingException('Booking not found.');
        if (!in_array($b['status'], ['Pending', 'Confirmed'], true)) throw new BookingException('This booking can no longer be cancelled.');
        $this->bookings->cancel($bookingId);
    }

    public function approve(int $bookingId): void
    {
        $b = $this->bookings->find($bookingId);
        if (!$b) throw new BookingException('Booking not found.');
        if ($b['status'] !== 'Pending') throw new BookingException('Only pending bookings can be approved.');
        $this->bookings->approve($bookingId);
    }

    public function deny(int $bookingId): void
    {
        $b = $this->bookings->find($bookingId);
        if (!$b) throw new BookingException('Booking not found.');
        if ($b['status'] !== 'Pending') throw new BookingException('Only pending bookings can be denied.');
        $this->bookings->deny($bookingId);
    }

    private function reference(): string
    {
        return 'LKB' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    }
}
