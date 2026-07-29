<?php
require_once __DIR__ . '/../../controllers/PaymentController.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['payment_id'])) {
    $paymentId = (int) $_POST['payment_id'];
    if ($_POST['action'] === 'confirm') {
        $success = updatePaymentStatus($paymentId, 'settlement');
        $_SESSION['payment_message'] = $success ? 'Pembayaran berhasil dikonfirmasi.' : 'Gagal mengonfirmasi pembayaran.';
    } elseif ($_POST['action'] === 'reject') {
        $success = updatePaymentStatus($paymentId, 'failed');
        $_SESSION['payment_message'] = $success ? 'Pembayaran berhasil ditolak.' : 'Gagal menolak pembayaran.';
    }
    header('Location: payments.php');
    exit;
}

$message = $_SESSION['payment_message'] ?? '';
unset($_SESSION['payment_message']);

ensurePaymentSchema();
$connection = getConnection();

$result = $connection->query("SELECT p.id, o.id AS order_no, u.name, p.payment_method, p.amount, p.payment_status, p.proof_file, p.payment_date
    FROM payments p
    JOIN orders o ON o.id = p.order_id
    JOIN users u ON u.id = o.user_id
    ORDER BY p.payment_date DESC");
$payments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$connection->close();

function translatePaymentStatus(string $status): string
{
    $status = strtolower(trim($status));
    return match ($status) {
        'settlement' => 'Terverifikasi',
        'pending' => 'Menunggu',
        'failed' => 'Ditolak',
        default => ucfirst($status),
    };
}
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
        <?php if ($message): ?>
          <div class="chip" style="margin-bottom:10px;background:rgba(59,130,246,0.08);color:#1d4ed8;border-color:rgba(59,130,246,0.2);"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <table>
          <thead><tr><th>ID</th><th>Pelanggan</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Bukti</th><th>Tanggal</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($payments as $payment): ?>
              <tr>
                <td><?php echo (int) $payment['id']; ?></td>
                <td><?php echo htmlspecialchars($payment['name']); ?></td>
                <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                <td>Rp <?php echo number_format((float) $payment['amount'], 0, ',', '.'); ?></td>
                <td><span class="badge <?php echo strtolower($payment['payment_status']) === 'settlement' ? 'ok' : 'warn'; ?>"><?php echo htmlspecialchars(translatePaymentStatus($payment['payment_status'])); ?></span></td>
                <td>
                  <?php if (!empty($payment['proof_file'])): ?>
                    <a href="../../<?php echo htmlspecialchars($payment['proof_file']); ?>" target="_blank">Lihat</a>
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($payment['payment_date']); ?></td>
                <td>
                  <?php $statusLower = strtolower($payment['payment_status']); ?>
                  <?php if ($statusLower === 'pending'): ?>
                    <form method="post" style="display:inline-flex;gap:6px;">
                      <input type="hidden" name="payment_id" value="<?php echo (int) $payment['id']; ?>">
                      <input type="hidden" name="action" value="confirm">
                      <button class="btn btn-primary" type="submit">Konfirmasi</button>
                    </form>
                    <form method="post" style="display:inline-flex;gap:6px;">
                      <input type="hidden" name="payment_id" value="<?php echo (int) $payment['id']; ?>">
                      <input type="hidden" name="action" value="reject">
                      <button class="btn btn-danger" type="submit">Tolak</button>
                    </form>
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>
</html>
