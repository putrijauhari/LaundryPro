<?php
require_once __DIR__ . '/../../controllers/OrderController.php';

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$stats = getDashboardStats();
$orders = getRecentOrders();
$pageTitle = 'Dashboard Admin';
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
          <li><a class="active" href="dashboard.php">Dashboard</a></li>
          <li><a href="customers.php">Pelanggan</a></li>
          <li><a href="packages.php">Paket</a></li>
          <li><a href="orders.php">Pesanan</a></li>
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
          <p class="eyebrow">Dashboard Admin</p>
          <h1 style="font-size:1.8rem; margin:4px 0 0; letter-spacing:-0.04em;">Ringkasan operasional laundry</h1>
        </div>
        <a class="btn btn-primary" href="orders.php">+ Tambah Pesanan</a>
      </div>

      <section class="stats-grid">
        <article class="stat-card"><div class="label">Total Pelanggan</div><div class="value"><?php echo number_format($stats['customers'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Transaksi Hari Ini</div><div class="value"><?php echo number_format($stats['orders_today'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Pendapatan</div><div class="value">Rp <?php echo number_format($stats['revenue'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Pesanan Aktif</div><div class="value"><?php echo number_format($stats['active_orders'], 0, ',', '.'); ?></div></article>
      </section>

      <section class="grid-2">
        <article class="table-card">
          <h3 style="margin-top:0;">Pesanan Terbaru</h3>
          <table>
            <thead>
              <tr><th>Nama</th><th>Paket</th><th>Berat</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php foreach ($orders as $order): ?>
                <tr>
                  <td><?php echo htmlspecialchars($order['name']); ?></td>
                  <td><?php echo htmlspecialchars($order['package_name']); ?></td>
                  <td><?php echo number_format((float) $order['weight'], 2, ',', '.'); ?> kg</td>
                  <td><span class="badge <?php echo $order['status'] === 'selesai' ? 'ok' : 'warn'; ?>"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </article>

        <article class="task-card">
          <h3 style="margin-top:0;">Tugas Hari Ini</h3>
          <ul style="padding-left: 16px; color: var(--muted); line-height: 1.6;">
            <li>Konfirmasi pembayaran 5 pesanan</li>
            <li>Update status cucian ke siap diambil</li>
            <li>Export laporan bulanan</li>
          </ul>
        </article>
      </section>
    </main>
  </div>
</body>
</html>
