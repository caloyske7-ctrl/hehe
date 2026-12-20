<?php
namespace Lakbay\Repositories;

use Lakbay\Core\Database;
use PDO;

final class FlightRepository
{
    private PDO $db;
    public function __construct() { $this->db = Database::pdo(); }

    private const BOOKED = '(SELECT COUNT(*) FROM booking_seats s WHERE s.flight_id = f.id AND s.active) AS booked';

    /** Upcoming flights, optionally filtered by origin / destination / date. */
    public function search(string $origin = '', string $dest = '', string $date = ''): array
    {
        $sql = 'SELECT f.*, ' . self::BOOKED . ' FROM flights f WHERE f.departure_at >= NOW()';
        $args = [];
        if ($origin !== '') { $sql .= ' AND f.origin ILIKE ?';         $args[] = "%$origin%"; }
        if ($dest   !== '') { $sql .= ' AND f.destination ILIKE ?';    $args[] = "%$dest%"; }
        if ($date   !== '') { $sql .= ' AND f.departure_at::date = ?'; $args[] = $date; }
        $s = $this->db->prepare($sql . ' ORDER BY f.departure_at');
        $s->execute($args);
        return $s->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query('SELECT f.*, ' . self::BOOKED . ' FROM flights f ORDER BY f.departure_at')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT f.*, ' . self::BOOKED . ' FROM flights f WHERE f.id = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function save(?int $id, string $origin, string $dest, string $departure, float $price, float $businessPrice): void
    {
        if ($id) {
            $this->db->prepare('UPDATE flights SET origin=?, destination=?, departure_at=?, price=?, business_price=? WHERE id=?')
                     ->execute([$origin, $dest, $departure, $price, $businessPrice, $id]);
        } else {
            $this->db->prepare('INSERT INTO flights (origin,destination,departure_at,price,business_price) VALUES (?,?,?,?,?)')
                     ->execute([$origin, $dest, $departure, $price, $businessPrice]);
        }
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM flights WHERE id = ?')->execute([$id]);
    }

    /** @return array<string,string> seat_code => passenger name for active reservations */
    public function takenSeats(int $flightId): array
    {
        $s = $this->db->prepare(
            "SELECT bs.seat_code, b.passenger_name FROM booking_seats bs
             JOIN bookings b ON b.id = bs.booking_id
             WHERE bs.flight_id = ? AND bs.active ORDER BY bs.seat_code");
        $s->execute([$flightId]);
        return $s->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** @return array<int,array{seat_code:string,passenger_name:string,status:string,reference:string}> */
    public function seatReservations(int $flightId): array
    {
        $s = $this->db->prepare(
            "SELECT bs.seat_code, b.passenger_name, b.status, b.reference
             FROM booking_seats bs JOIN bookings b ON b.id = bs.booking_id
             WHERE bs.flight_id = ? AND bs.active
             ORDER BY b.status, bs.seat_code");
        $s->execute([$flightId]);
        return $s->fetchAll();
    }
}
