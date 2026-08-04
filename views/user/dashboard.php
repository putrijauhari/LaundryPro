<?php
require_once __DIR__ . '/../../controllers/OrderController.php';

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'user') {
    header('Location: ../auth/login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$userOrders = getUserOrders($userId);
$userSummary = getUserSummary($userId);
$pageTitle = 'Dashboard User';

function translateOrderStatus(string $status): string
{
    $status = strtolower(trim($status));
    return match ($status) {
        'menunggu' => 'Menunggu',
        'diterima' => 'Diterima',
        'diproses' => 'Diproses',
        'dicuci' => 'Dicuci',
        'disetrika' => 'Disetrika',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'ditolak' => 'Pesanan ditolak',
        'pending' => 'Menunggu',
        'failed' => 'Pesanan ditolak',
        'settlement' => 'Terverifikasi',
        default => ucfirst($status),
    };
}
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
      <p style="color: rgba(255,255,255,0.7);">User Panel</p>
      <nav>
        <ul>
          <li><a class="active" href="dashboard.php">Dashboard</a></li>
          <li><a href="order.php">Buat Pesanan</a></li>
          <li><a href="tracking.php">Tracking</a></li>
          <li><a href="payment.php">Pembayaran</a></li>
          <li><a href="profile.php">Profil</a></li>
          <li><a href="../auth/logout.php">Keluar</a></li>
        </ul>
      </nav>
    </aside>

    <main class="main-panel">
      <div class="topbar">
        <div>
          <p class="eyebrow">Dashboard User</p>
          <h1 style="font-size:1.8rem; margin:4px 0 0; letter-spacing:-0.04em;">Status pesanan Anda</h1>
        </div>
        <a class="btn btn-primary" href="order.php">+ Pesan Laundry</a>
      </div>

      <section class="stats-grid">
        <article class="stat-card"><div class="label">Total Transaksi</div><div class="value"><?php echo number_format($userSummary['total_orders'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Pesanan Aktif</div><div class="value"><?php echo number_format($userSummary['active_orders'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Belum Dibayar</div><div class="value"><?php echo number_format($userSummary['pending_orders'], 0, ',', '.'); ?></div></article>
        <article class="stat-card"><div class="label">Status</div><div class="value"><?php echo htmlspecialchars(translateOrderStatus($userSummary['latest_status'])); ?></div></article>
      </section>

      <section class="grid-2">
        <article class="table-card">
          <h3 style="margin-top:0;">Riwayat Pesanan</h3>
          <table>
            <thead>
              <tr><th>ID</th><th>Paket</th><th>Berat</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php foreach ($userOrders as $order): ?>
                <?php $displayStatus = $order['status'] === 'ditolak' ? $order['status'] : ($order['payment_status'] ?: $order['status']); ?>
                <?php $normalizedStatus = strtolower($displayStatus); ?>
                <?php $badgeClass = $normalizedStatus === 'settlement' || $normalizedStatus === 'selesai' ? 'ok' : ($normalizedStatus === 'ditolak' || $normalizedStatus === 'failed' ? 'danger' : 'warn'); ?>
                <tr>
                  <td><?php echo (int) $order['id']; ?></td>
                  <td><?php echo htmlspecialchars($order['package_name']); ?></td>
                  <td><?php echo number_format((float) $order['weight'], 2, ',', '.'); ?> kg</td>
                  <td><span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars(translateOrderStatus($displayStatus)); ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </article>

      </section>
    </main>
  </div>
  <script src="../../assets/js/app.js"></script>
</body>
</html>
