<?php
namespace Lakbay\Repositories;

use Lakbay\Core\Database;
use PDO;

final class BookingRepository
{
    private PDO $db;
    public function __construct() { $this->db = Database::pdo(); }

    private const SELECT = "SELECT b.*, f.origin, f.destination, f.departure_at, u.name AS account_name,
        (SELECT string_agg(s.seat_code, ', ' ORDER BY s.seat_code) FROM booking_seats s WHERE s.booking_id = b.id) AS seats
        FROM bookings b JOIN flights f ON f.id = b.flight_id JOIN users u ON u.id = b.user_id";

    public function find(int $id): ?array
    {
        $s = $this->db->prepare(self::SELECT . ' WHERE b.id = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function forUser(int $userId): array
    {
        $s = $this->db->prepare(self::SELECT . ' WHERE b.user_id = ? ORDER BY b.created_at DESC');
        $s->execute([$userId]);
        return $s->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query(self::SELECT . ' ORDER BY b.created_at DESC')->fetchAll();
    }

    public function create(string $ref, int $userId, int $flightId, string $passenger, float $total): int
    {
        $s = $this->db->prepare("INSERT INTO bookings (reference,user_id,flight_id,passenger_name,total,status) VALUES (?,?,?,?,?,'Pending') RETURNING id");
        $s->execute([$ref, $userId, $flightId, $passenger, $total]);
        return (int)$s->fetchColumn();
    }

    public function addSeat(int $bookingId, int $flightId, string $seat): void
    {
        $this->db->prepare('INSERT INTO booking_seats (booking_id,flight_id,seat_code) VALUES (?,?,?)')
                 ->execute([$bookingId, $flightId, $seat]);
    }

    public function cancel(int $bookingId): void
    {
        $this->db->beginTransaction();
        $this->db->prepare("UPDATE bookings SET status='Cancelled' WHERE id=?")->execute([$bookingId]);
        $this->db->prepare('UPDATE booking_seats SET active=FALSE WHERE booking_id=?')->execute([$bookingId]);
        $this->db->commit();
    }

    public function approve(int $bookingId): void
    {
        $this->db->prepare("UPDATE bookings SET status='Confirmed' WHERE id=? AND status='Pending'")->execute([$bookingId]);
    }

    public function deny(int $bookingId): void
    {
        $this->db->beginTransaction();
        $this->db->prepare("UPDATE bookings SET status='Denied' WHERE id=? AND status='Pending'")->execute([$bookingId]);
        $this->db->prepare('UPDATE booking_seats SET active=FALSE WHERE booking_id=?')->execute([$bookingId]);
        $this->db->commit();
    }
}
