<?php
// Usage: php database/seed.php   (creates the admin account and sample flights)
require __DIR__ . '/../bootstrap.php';

use Lakbay\Core\Database;

$pdo = Database::pdo();
$pdo->prepare("INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?, 'admin') ON CONFLICT (email) DO NOTHING")
    ->execute(['Administrator', 'admin@lakbay.ph', password_hash('admin123', PASSWORD_DEFAULT)]);

$flights = [
    ['Cebu', 'Siargao', 1, '07:30', 2450, 4200], ['Cebu', 'Bohol (Tagbilaran)', 1, '09:15', 1650, 2900],
    ['Manila', 'Cebu', 2, '06:00', 3200, 5400], ['Cebu', 'Dumaguete', 2, '13:40', 1890, 3200],
    ['Manila', 'Puerto Princesa', 3, '10:20', 3650, 5900], ['Davao', 'Cebu', 3, '15:05', 2780, 4600],
    ['Cebu', 'Boracay (Caticlan)', 4, '08:45', 2990, 4800], ['Iloilo', 'Cebu', 5, '17:30', 1990, 3400],
];
$ins = $pdo->prepare('INSERT INTO flights (origin,destination,departure_at,price,business_price) VALUES (?,?,?,?,?)');
foreach ($flights as [$o, $d, $days, $t, $p, $bp]) {
    $ins->execute([$o, $d, date('Y-m-d', strtotime("+$days day")) . " $t:00", $p, $bp]);
}
echo "Seeded. Admin login: admin@lakbay.ph / admin123\n";
