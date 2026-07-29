<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

function loginUser(string $email, string $password, string $selectedRole = ''): array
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
        seedDemoUsers();

        $connection = getConnection();
        $stmt = $connection->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        $connection->close();
    }

    if (!$user) {
        return ['success' => false, 'message' => 'Email tidak ditemukan.'];
    }

    $storedPassword = (string) ($user['password'] ?? '');
    $passwordMatches = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);

    if (!$passwordMatches) {
        return ['success' => false, 'message' => 'Password salah.'];
    }

    if ($selectedRole !== '' && $selectedRole !== $user['role']) {
        return ['success' => false, 'message' => 'Peran yang dipilih tidak sesuai dengan akun ini.'];
    }

    session_start();
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];

    return [
        'success' => true,
        'message' => 'Login berhasil.',
        'role' => $user['role'],
        'name' => $user['name'],
        'redirect' => appUrl($user['role'] === 'admin' ? 'views/admin/customers.php' : 'views/user/dashboard.php')
    ];
}

function seedDemoUsers(): void
{
    initSchema();
    $connection = getConnection();

    $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
    $userHash = password_hash('user123', PASSWORD_DEFAULT);

    $connection->query("INSERT IGNORE INTO users (id, name, email, phone, password, role) VALUES
        (1, 'Administrator', 'admin@laundrypro.id', '081111111111', '$adminHash', 'admin'),
        (2, 'Customer Demo', 'user@laundrypro.id', '082222222222', '$userHash', 'user')");

    $connection->query("INSERT IGNORE INTO packages (id, name, price_per_kg, description) VALUES
        (1, 'Reguler', 7000, 'Cuci + setrika'),
        (2, 'Express', 10000, 'Proses cepat 6-8 jam'),
        (3, 'Premium', 14000, 'Dry cleaning premium')");

    $connection->query("INSERT IGNORE INTO orders (id, user_id, package_id, weight, total_price, status, created_at) VALUES
        (1, 2, 2, 4.00, 40000.00, 'diproses', '2026-06-15 09:30:00'),
        (2, 2, 1, 6.00, 42000.00, 'selesai', '2026-06-13 13:00:00')");

    $connection->query("INSERT IGNORE INTO settings (id, app_name, address, phone, logo) VALUES
        (1, 'LaundryPro', 'Jl. Merdeka No. 20', '0812-3456-7890', 'logo.png')");

    $connection->query("CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL UNIQUE,
        transaction_id VARCHAR(100) DEFAULT NULL,
        payment_method VARCHAR(50) DEFAULT NULL,
        amount DECIMAL(12,2) NOT NULL DEFAULT 0,
        payment_status VARCHAR(30) NOT NULL DEFAULT 'pending',
        payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $connection->query("INSERT IGNORE INTO payments (id, order_id, transaction_id, payment_method, amount, payment_status, payment_date) VALUES
        (1, 1, 'TRX-001', 'QRIS', 40000.00, 'settlement', '2026-06-15 10:00:00'),
        (2, 2, 'TRX-002', 'Transfer Bank', 42000.00, 'settlement', '2026-06-13 14:00:00')");

    $connection->close();
}

function registerUser(string $name, string $email, string $password, string $phone = ''): array
{
    initSchema();

    $connection = getConnection();

    // Check existing
    $stmt = $connection->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $existing = $result->fetch_assoc();
    $stmt->close();

    if ($existing) {
        $connection->close();
        return ['success' => false, 'message' => 'Email sudah terdaftar. Silakan gunakan email lain atau masuk.'];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $connection->prepare('INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)');
    $role = 'user';
    $stmt->bind_param('sssss', $name, $email, $phone, $hash, $role);
    $ok = $stmt->execute();
    $stmt->close();
    $connection->close();

    if (!$ok) {
        return ['success' => false, 'message' => 'Gagal mendaftar. Silakan coba lagi.'];
    }

    return ['success' => true, 'message' => 'Pendaftaran berhasil. Silakan masuk.', 'redirect' => appUrl('views/auth/login.php?registered=1')];
}
