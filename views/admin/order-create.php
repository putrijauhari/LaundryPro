<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

initSchema();
$connection = getConnection();
$message = '';

$users = $connection->query("SELECT id, name FROM users WHERE role='user' ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$packages = $connection->query("SELECT id, name, price_per_kg FROM packages ORDER BY id")->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = trim($_POST['customer_name'] ?? '');
    $customerEmail = trim($_POST['customer_email'] ?? '');
    $customerPhone = trim($_POST['customer_phone'] ?? '');
    $packageId = (int) ($_POST['package_id'] ?? 0);
    $weight = (float) ($_POST['weight'] ?? 0);
    $package = $connection->query("SELECT price_per_kg FROM packages WHERE id = $packageId")->fetch_assoc();
    $total = $package ? (float) $package['price_per_kg'] * $weight : 0;
    $userId = 0;

    if ($customerName === '' || $customerEmail === '') {
        $message = 'Nama dan email pelanggan wajib diisi untuk mencatat pesanan.';
    } else {
        $stmt = $connection->prepare('SELECT id, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $customerEmail);
        $stmt->execute();
        $existingUser = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($existingUser && $existingUser['role'] !== 'user') {
            $message = 'Email sudah terdaftar sebagai admin, gunakan email pelanggan lain.';
        } else {
            if ($existingUser) {
                $userId = (int) $existingUser['id'];
            } else {
                $defaultPassword = password_hash('123456', PASSWORD_DEFAULT);
                $stmt = $connection->prepare('INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, "user")');
                $stmt->bind_param('ssss', $customerName, $customerEmail, $customerPhone, $defaultPassword);
                $stmt->execute();
                $userId = (int) $connection->insert_id;
                $stmt->close();
                $message = 'Pelanggan baru otomatis ditambahkan.';
            }
        }
    }

    if ($userId > 0 && $package && $weight > 0 && $message === '') {
        $stmt = $connection->prepare('INSERT INTO orders (user_id, package_id, weight, total_price, status) VALUES (?, ?, ?, ?, "menunggu")');
        $stmt->bind_param('iidd', $userId, $packageId, $weight, $total);
        $stmt->execute();
        $stmt->close();
        $message = 'Pesanan berhasil dibuat dan pelanggan tercatat otomatis.';
    } elseif ($userId > 0 && $package && $weight > 0 && strpos($message, 'otomatis') !== false) {
        $stmt = $connection->prepare('INSERT INTO orders (user_id, package_id, weight, total_price, status) VALUES (?, ?, ?, ?, "menunggu")');
        $stmt->bind_param('iidd', $userId, $packageId, $weight, $total);
        $stmt->execute();
        $stmt->close();
        $message = 'Pesanan berhasil dibuat dan pelanggan tercatat otomatis.';
    }
}

$connection->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Pesanan</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
  <div class="dashboard-shell">
    <aside class="sidebar">
      <a class="brand" href="../../index.php">LaundryPro</a>
      <p style="color: rgba(255,255,255,0.7);">Admin Panel</p>
      <nav><ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="customers.php">Pelanggan</a></li>
        <li><a href="packages.php">Paket</a></li>
        <li><a href="orders.php">Pesanan</a></li>
        <li><a href="payments.php">Pembayaran</a></li>
        <li><a href="reports.php">Laporan</a></li>
        <li><a href="settings.php">Pengaturan</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Pesanan</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Tambah pesanan admin</h1></div></div>
      <?php if ($message): ?><div class="chip" style="margin-bottom:10px;background:rgba(52,168,83,0.08);color:#166534;border-color:rgba(52,168,83,0.2);"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
      <section class="table-card" style="max-width:720px;">
        <form class="login-form" method="post">
          <label>Nama Pelanggan<input type="text" name="customer_name" required placeholder="Nama lengkap pelanggan"></label>
          <label>Email Pelanggan<input type="email" name="customer_email" required placeholder="email@domain.com"></label>
          <label>Telepon Pelanggan<input name="customer_phone" placeholder="0812xxxxxxx"></label>
          <label>Paket
            <select name="package_id" required>
              <?php foreach ($packages as $package): ?>
                <option value="<?php echo (int) $package['id']; ?>"><?php echo htmlspecialchars($package['name']); ?> - Rp <?php echo number_format((float) $package['price_per_kg'], 0, ',', '.'); ?>/kg</option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>Berat (kg)<input type="number" name="weight" step="0.1" min="1" value="3" required></label>
          <button class="btn btn-primary" type="submit">Simpan pesanan</button>
        </form>
        </form>
      </section>
    </main>
  </div>
</body>
</html>
