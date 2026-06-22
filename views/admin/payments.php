<?php
require_once __DIR__ . '/../../controllers/PaymentController.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

ensurePaymentSchema();
seedDemoUsers();
$connection = getConnection();

$result = $connection->query("SELECT p.id, o.id AS order_no, u.name, p.payment_method, p.amount, p.payment_status, p.payment_date
    FROM payments p
    JOIN orders o ON o.id = p.order_id
    JOIN users u ON u.id = o.user_id
    ORDER BY p.payment_date DESC");
$payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$connection->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran</title>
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
        <li><a class="active" href="payments.php">Pembayaran</a></li>
        <li><a href="reports.php">Laporan</a></li>
        <li><a href="settings.php">Pengaturan</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Transaksi</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Pembayaran laundry</h1></div></div>
      <section class="table-card">
        <h3 style="margin-top:0;">Riwayat pembayaran</h3>
        <table>
          <thead><tr><th>ID</th><th>Order</th><th>Pelanggan</th><th>Metode</th><th>Amount</th><th>Status</th><th>Tanggal</th></tr></thead>
          <tbody>
            <?php foreach ($payments as $payment): ?>
              <tr>
                <td>#<?php echo (int) $payment['id']; ?></td>
                <td>#<?php echo (int) $payment['order_no']; ?></td>
                <td><?php echo htmlspecialchars($payment['name']); ?></td>
                <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                <td>Rp <?php echo number_format((float) $payment['amount'], 0, ',', '.'); ?></td>
                <td><span class="badge ok"><?php echo htmlspecialchars($payment['payment_status']); ?></span></td>
                <td><?php echo htmlspecialchars($payment['payment_date']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>
</html>
