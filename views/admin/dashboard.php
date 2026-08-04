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
          <h1 class="dashboard-title">Ringkasan operasional laundry</h1>
        </div>
        <div class="topbar-actions">
          <a class="btn btn-secondary" href="reports.php">Laporan</a>
          <a class="btn btn-primary" href="orders.php">+ Tambah Pesanan</a>
        </div>
      </div>

      <section class="summary-banner">
        <div>
          <p class="summary-kicker">Hari ini</p>
          <h2><?php echo number_format($stats['orders_today'], 0, ',', '.'); ?> transaksi aktif</h2>
          <p>Semua pelanggan, pembayaran, dan jadwal pickup tersedia dalam satu dashboard agar tim operasional bisa bekerja lebih cepat.</p>
        </div>
        <div class="summary-metrics">
          <div class="metric-pill">Target <strong>85%</strong></div>
          <div class="metric-pill">Efisiensi <strong>+12%</strong></div>
          <div class="metric-pill">Reminder <strong>3 item</strong></div>
        </div>
      </section>

      <section class="stats-grid">
        <article class="stat-card stat-card--orange">
          <div class="label">Total Pelanggan</div>
          <div class="value"><?php echo number_format($stats['customers'], 0, ',', '.'); ?></div>
        </article>
        <article class="stat-card">
          <div class="label">Transaksi Hari Ini</div>
          <div class="value"><?php echo number_format($stats['orders_today'], 0, ',', '.'); ?></div>
        </article>
        <article class="stat-card">
          <div class="label">Pendapatan</div>
          <div class="value">Rp <?php echo number_format($stats['revenue'], 0, ',', '.'); ?></div>
        </article>
        <article class="stat-card">
          <div class="label">Pesanan Aktif</div>
          <div class="value"><?php echo number_format($stats['active_orders'], 0, ',', '.'); ?></div>
        </article>
      </section>

      <section class="dashboard-panels">
        <article class="table-card panel-strong">
          <div class="panel-head">
            <h3>Pesanan Terbaru</h3>
            <a href="orders.php" class="panel-link">Lihat semua</a>
          </div>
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
                  <td><span class="badge <?php echo $order['status'] === 'selesai' ? 'ok' : ($order['status'] === 'ditolak' ? 'danger' : 'warn'); ?>"><?php echo htmlspecialchars($order['status'] === 'ditolak' ? 'Pesanan ditolak' : ucfirst($order['status'])); ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </article>

        <article class="task-card">
          <div class="panel-head">
            <h3>Tugas Hari Ini</h3>
            <span class="panel-pill">Prioritas</span>
          </div>
          <ul class="task-list">
            <li>Konfirmasi pembayaran 5 pesanan</li>
            <li>Update status cucian ke siap diambil</li>
            <li>Export laporan bulanan</li>
          </ul>

          <div class="progress-list">
            <div class="progress-row">
              <span>Konfirmasi pembayaran</span>
              <strong>72%</strong>
            </div>
            <div class="progress-track"><div class="progress-fill" style="width:72%"></div></div>

            <div class="progress-row">
              <span>Proses cucian</span>
              <strong>81%</strong>
            </div>
            <div class="progress-track"><div class="progress-fill" style="width:81%"></div></div>
          </div>
        </article>
      </section>

      <section class="dashboard-panels dashboard-panels--bottom">
        <article class="task-card">
          <div class="panel-head">
            <h3>Catatan Operasional</h3>
            <span class="panel-pill">Update</span>
          </div>
          <div class="note-list">
            <div class="note-item">
              <strong>11.00</strong>
              <span>Pickup paket express tiba di lokasi pelanggan.</span>
            </div>
            <div class="note-item">
              <strong>14.30</strong>
              <span>Penjadwalan mesin cuci untuk sesi siang telah selesai.</span>
            </div>
            <div class="note-item">
              <strong>17.00</strong>
              <span>Verifikasi stok deterjen & pewangi hari ini sedang dilakukan.</span>
            </div>
          </div>
        </article>

        <article class="task-card">
          <div class="panel-head">
            <h3>Estimasi Pickup</h3>
            <span class="panel-pill">Hari ini</span>
          </div>
          <div class="pickup-grid">
            <div class="pickup-card">
              <span>08.00</span>
              <strong>3 pesanan</strong>
            </div>
            <div class="pickup-card">
              <span>12.00</span>
              <strong>6 pesanan</strong>
            </div>
            <div class="pickup-card">
              <span>16.00</span>
              <strong>4 pesanan</strong>
            </div>
          </div>
        </article>
      </section>
    </main>
  </div>
</body>
</html>
