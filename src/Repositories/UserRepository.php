<?php
namespace Lakbay\Repositories;

use Lakbay\Core\Database;
use PDO;

final class UserRepository
{
    private PDO $db;
    public function __construct() { $this->db = Database::pdo(); }

    public function findById(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $s = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $s->execute([strtolower($email)]);
        return $s->fetch() ?: null;
    }

    public function create(string $name, string $email, string $password): array
    {
        $s = $this->db->prepare("INSERT INTO users (name,email,password_hash) VALUES (?,?,?) RETURNING *");
        $s->execute([$name, strtolower($email), password_hash($password, PASSWORD_DEFAULT)]);
        return $s->fetch();
    }
}
