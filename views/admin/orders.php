<?php
require_once __DIR__ . '/../../controllers/OrderController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$orders = getRecentOrders();
$pageTitle = 'Manajemen Pesanan';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $pageTitle; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
  <div class="dashboard-shell">
    <aside class="sidebar">
      <a class="brand" href="../../index.php">LaundryPro</a>
      <p style="color: rgba(255,255,255,0.7);">Admin Panel</p>
      <nav>
        <ul>
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a href="customers.php">Pelanggan</a></li>
          <li><a href="packages.php">Paket</a></li>
          <li><a class="active" href="orders.php">Pesanan</a></li>
          <li><a href="payments.php">Pembayaran</a></li>
          <li><a href="reports.php">Laporan</a></li>
          <li><a href="settings.php">Pengaturan</a></li>
          <li><a href="../auth/logout.php">Keluar</a></li>
        </ul>
      </nav>
    </aside>

    <main class="main-panel">
      <div class="topbar">
        <div>
          <p class="eyebrow">Pesanan</p>
          <h1 style="font-size:1.8rem; margin:4px 0 0; letter-spacing:-0.04em;">Kelola pesanan laundry</h1>
        </div>
        <a class="btn btn-primary" href="order-create.php">+ Tambah Pesanan</a>
      </div>

      <section class="table-card">
        <h3 style="margin-top:0;">Daftar pesanan terbaru</h3>
        <table>
          <thead>
            <tr><th>ID</th><th>Pelanggan</th><th>Paket</th><th>Berat</th><th>Total</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td>#<?php echo (int) $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['name']); ?></td>
                <td><?php echo htmlspecialchars($order['package_name']); ?></td>
                <td><?php echo number_format((float) $order['weight'], 2, ',', '.'); ?> kg</td>
                <td>Rp <?php echo number_format((float) $order['total_price'], 0, ',', '.'); ?></td>
                <td><span class="badge <?php echo $order['status'] === 'selesai' ? 'ok' : 'warn'; ?>"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>
</html>
