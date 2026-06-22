<?php
require_once __DIR__ . '/../../controllers/OrderController.php';
require_once __DIR__ . '/../../config/database.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$stats = getDashboardStats();
initSchema();
$connection = getConnection();
$monthly = $connection->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS period, COUNT(*) AS total_orders, COALESCE(SUM(total_price), 0) AS revenue
    FROM orders
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY period DESC LIMIT 6");
$rows = $monthly ? $monthly->fetch_all(MYSQLI_ASSOC) : [];
$connection->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan</title>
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
        <li><a class="active" href="reports.php">Laporan</a></li>
        <li><a href="settings.php">Pengaturan</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Analitik</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Laporan operasional</h1></div></div>
      <section class="stats-grid">
        <article class="stat-card"><div class="label">Total Pelanggan</div><div class="value"><?php echo number_format($stats['customers'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Transaksi Hari Ini</div><div class="value"><?php echo number_format($stats['orders_today'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Pendapatan Hari Ini</div><div class="value">Rp <?php echo number_format($stats['revenue'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Pesanan Aktif</div><div class="value"><?php echo number_format($stats['active_orders'], 0, ',', '.'); ?></div></article>
      </section>
      <section class="table-card">
        <h3 style="margin-top:0;">Ringkasan bulanan</h3>
        <table>
          <thead><tr><th>Periode</th><th>Total Order</th><th>Pendapatan</th></tr></thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['period']); ?></td>
                <td><?php echo number_format((int) $row['total_orders'], 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format((float) $row['revenue'], 0, ',', '.'); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>
</html>
