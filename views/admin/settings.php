<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

initSchema();
seedDemoUsers();
$connection = getConnection();
$connection->query("CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    app_name VARCHAR(150) NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    logo VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$connection->query("INSERT IGNORE INTO settings (id, app_name, address, phone, logo) VALUES (1, 'LaundryPro', 'Jl. Merdeka No. 20', '0812-3456-7890', 'logo.png')");
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appName = trim($_POST['app_name'] ?? 'LaundryPro');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $stmt = $connection->prepare('UPDATE settings SET app_name = ?, address = ?, phone = ? WHERE id = 1');
    $stmt->bind_param('sss', $appName, $address, $phone);
    $stmt->execute();
    $stmt->close();
    $message = 'Pengaturan berhasil disimpan.';
}

$setting = $connection->query('SELECT * FROM settings WHERE id = 1')->fetch_assoc();
$connection->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengaturan</title>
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
        <li><a class="active" href="settings.php">Pengaturan</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Konfigurasi</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Pengaturan aplikasi</h1></div></div>
      <?php if ($message): ?><div class="chip" style="margin-bottom:10px;background:rgba(52,168,83,0.08);color:#166534;border-color:rgba(52,168,83,0.2);"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
      <section class="table-card" style="max-width:720px;">
        <form class="login-form" method="post">
          <label>Nama aplikasi<input name="app_name" value="<?php echo htmlspecialchars($setting['app_name'] ?? 'LaundryPro'); ?>"></label>
          <label>Alamat<input name="address" value="<?php echo htmlspecialchars($setting['address'] ?? ''); ?>"></label>
          <label>Telepon<input name="phone" value="<?php echo htmlspecialchars($setting['phone'] ?? ''); ?>"></label>
          <button class="btn btn-primary" type="submit">Simpan pengaturan</button>
        </form>
      </section>
    </main>
  </div>
</body>
</html>
