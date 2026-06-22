<?php
require_once __DIR__ . '/../config/database.php';

function loginUser(string $email, string $password): array
{
    initSchema();

    $connection = getConnection();
    $stmt = $connection->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $connection->close();

    if (!$user) {
        return ['success' => false, 'message' => 'Email tidak ditemukan.'];
    }

    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Password salah.'];
    }

    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];

    return [
        'success' => true,
        'message' => 'Login berhasil.',
        'role' => $user['role'],
        'name' => $user['name'],
        'redirect' => $user['role'] === 'admin' ? '/views/admin/dashboard.php' : '/views/user/dashboard.php'
    ];
}

function seedDemoUsers(): void
{
    initSchema();
    $connection = getConnection();

    $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
    $userHash = password_hash('user123', PASSWORD_DEFAULT);

    $connection->query("INSERT INTO users (id, name, email, phone, password, role) VALUES
        (1, 'Administrator', 'admin@laundrypro.id', '081111111111', '$adminHash', 'admin'),
        (2, 'Customer Demo', 'user@laundrypro.id', '082222222222', '$userHash', 'user')
        ON DUPLICATE KEY UPDATE email=VALUES(email), password=VALUES(password)");

    $connection->query("INSERT IGNORE INTO packages (id, name, price_per_kg, description) VALUES
        (1, 'Reguler', 7000, 'Cuci + setrika'),
        (2, 'Express', 10000, 'Proses cepat 6-8 jam'),
        (3, 'Premium', 14000, 'Dry cleaning premium')");

    $connection->query("INSERT IGNORE INTO orders (id, user_id, package_id, weight, total_price, status, created_at) VALUES
        (1, 2, 2, 4.00, 40000.00, 'diproses', '2026-06-15 09:30:00'),
        (2, 2, 1, 6.00, 42000.00, 'selesai', '2026-06-13 13:00:00')");

    $connection->close();
}
