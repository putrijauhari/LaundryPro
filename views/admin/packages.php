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
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = (float) ($_POST['price_per_kg'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    if ($name !== '') {
        $stmt = $connection->prepare('INSERT INTO packages (name, price_per_kg, description) VALUES (?, ?, ?)');
        $stmt->bind_param('sds', $name, $price, $description);
        $stmt->execute();
        $stmt->close();
        $message = 'Paket berhasil disimpan.';
    }
}

$result = $connection->query('SELECT id, name, price_per_kg, description FROM packages ORDER BY id DESC');
$packages = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$connection->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajemen Paket</title>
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
        <li><a class="active" href="packages.php">Paket</a></li>
        <li><a href="orders.php">Pesanan</a></li>
        <li><a href="payments.php">Pembayaran</a></li>
        <li><a href="reports.php">Laporan</a></li>
        <li><a href="settings.php">Pengaturan</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Data Master</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Manajemen paket laundry</h1></div></div>
      <?php if ($message): ?><div class="chip" style="margin-bottom:10px;background:rgba(52,168,83,0.08);color:#166534;border-color:rgba(52,168,83,0.2);"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
      <section class="grid-2">
        <article class="table-card">
          <h3 style="margin-top:0;">Daftar paket</h3>
          <table>
            <thead><tr><th>Nama</th><th>Harga/kg</th><th>Deskripsi</th></tr></thead>
            <tbody>
              <?php foreach ($packages as $package): ?>
                <tr>
                  <td><?php echo htmlspecialchars($package['name']); ?></td>
                  <td>Rp <?php echo number_format((float) $package['price_per_kg'], 0, ',', '.'); ?></td>
                  <td><?php echo htmlspecialchars($package['description'] ?? '-'); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </article>
        <article class="task-card">
          <h3 style="margin-top:0;">Tambah paket</h3>
          <form class="login-form" method="post">
            <label>Nama paket<input name="name" required></label>
            <label>Harga per kg<input type="number" name="price_per_kg" step="0.01" required></label>
            <label>Deskripsi<textarea name="description" rows="4" style="border:1px solid var(--line);border-radius:14px;padding:12px 14px;font:inherit;"></textarea></label>
            <button class="btn btn-primary" type="submit">Simpan</button>
          </form>
        </article>
      </section>
    </main>
  </div>
</body>
</html>
