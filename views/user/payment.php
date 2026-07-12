<?php
require_once __DIR__ . '/../../controllers/PaymentController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'user') {
  header('Location: ../auth/login.php');
  exit;
}

$userId = (int) $_SESSION['user_id'];
$unpaidOrders = getUnpaidUserOrders($userId);
$paymentHistory = getPaymentHistory($userId);
$message = '';
$paymentToken = '';
$paymentPayload = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $selectedOrderId = (int) ($_POST['order_id'] ?? 0);
  $selectedOrder = null;

  foreach ($unpaidOrders as $order) {
    if ((int) $order['id'] === $selectedOrderId) {
      $selectedOrder = $order;
      break;
    }
  }

  if ($selectedOrder) {
    $connection = getConnection();
    $stmt = $connection->prepare('SELECT name, email, phone FROM users WHERE id = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $customer = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $connection->close();

    $paymentPayload = createPaymentPayload($selectedOrder, $customer);
    $paymentResult = requestMidtransToken($paymentPayload);
    $paymentToken = $paymentResult['token'] ?? '';
    $message = $paymentResult['message'];

    if ($paymentToken !== '') {
      upsertPaymentRecord(
        (int) $selectedOrder['id'],
        $paymentPayload['transaction_details']['order_id'],
        $paymentResult['demo'] ? 'DEMO' : 'Midtrans Snap',
        (float) $selectedOrder['total_price'],
        'pending'
      );
    }
  } else {
    $message = 'Pesanan tidak ditemukan atau sudah dibayar.';
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran User</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/styles.css">
  <?php if ($paymentToken && isMidtransConfigured()): ?>
  <?php $midtrans = midtransConfig(); ?>
  <script src="<?php echo htmlspecialchars($midtrans['is_production'] ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js'); ?>" data-client-key="<?php echo htmlspecialchars($midtrans['client_key']); ?>"></script>
  <?php endif; ?>
</head>
<body>
  <div class="dashboard-shell">
    <aside class="sidebar">
      <a class="brand" href="../../index.php">LaundryPro</a>
      <p style="color: rgba(255,255,255,0.7);">User Panel</p>
      <nav><ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="order.php">Buat Pesanan</a></li>
        <li><a href="tracking.php">Tracking</a></li>
        <li><a class="active" href="payment.php">Pembayaran</a></li>
        <li><a href="profile.php">Profil</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Pembayaran</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Invoice dan status pembayaran</h1></div></div>
      <?php if ($message): ?>
        <div class="chip" style="margin-bottom:10px;background:rgba(52,168,83,0.08);color:#166534;border-color:rgba(52,168,83,0.2);"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>
      <section class="grid-2">
        <article class="table-card">
          <h3 style="margin-top:0;">Pilih tagihan</h3>
          <?php if ($unpaidOrders): ?>
            <form class="login-form" method="post" action="payment.php">
              <label>Pesanan
                <select name="order_id" required>
                  <?php foreach ($unpaidOrders as $order): ?>
                    <option value="<?php echo (int) $order['id']; ?>">#<?php echo (int) $order['id']; ?> - <?php echo htmlspecialchars($order['package_name']); ?> - Rp <?php echo number_format((float) $order['total_price'], 0, ',', '.'); ?></option>
                  <?php endforeach; ?>
                </select>
              </label>
              <button class="btn btn-primary" type="submit">Buat Token Pembayaran</button>
            </form>
          <?php else: ?>
            <p>Semua pesanan sudah dibayar atau belum ada pesanan terbuka.</p>
          <?php endif; ?>

          <?php if ($paymentToken): ?>
            <div class="chip" style="margin-top: 14px; background: rgba(52,168,83,0.08); color: #166534; border-color: rgba(52,168,83,0.2);">Token pembayaran siap diproses.</div>
            <button class="btn btn-primary" style="margin-top: 12px;" type="button" data-payment-token="<?php echo htmlspecialchars($paymentToken); ?>"><?php echo isMidtransConfigured() ? 'Lanjutkan ke Midtrans' : 'Lanjutkan ke Simulasi Pembayaran'; ?></button>
          <?php endif; ?>
        </article>
        <article class="task-card">
          <h3 style="margin-top:0;">Metode pembayaran</h3>
          <ul style="padding-left:16px;line-height:1.8;color:var(--muted);">
            <li>QRIS</li>
            <li>Transfer Bank</li>
            <li>E-Wallet</li>
            <li>Virtual Account</li>
            <li>Kartu Kredit</li>
          </ul>
        </article>
      </section>

      <section class="table-card" style="margin-top: 18px;">
        <h3 style="margin-top:0;">Riwayat pembayaran</h3>
        <table>
          <thead><tr><th>Order</th><th>Paket</th><th>Metode</th><th>Amount</th><th>Status</th><th>Tanggal</th></tr></thead>
          <tbody>
            <?php foreach ($paymentHistory as $payment): ?>
              <tr>
                <td>#<?php echo (int) $payment['order_id']; ?></td>
                <td><?php echo htmlspecialchars($payment['package_name']); ?></td>
                <td><?php echo htmlspecialchars($payment['payment_method'] ?? '-'); ?></td>
                <td>Rp <?php echo number_format((float) $payment['amount'], 0, ',', '.'); ?></td>
                <td><span class="badge <?php echo $payment['payment_status'] === 'settlement' ? 'ok' : 'warn'; ?>"><?php echo htmlspecialchars($payment['payment_status']); ?></span></td>
                <td><?php echo htmlspecialchars($payment['payment_date']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
  <script src="../../assets/js/app.js"></script>
</body>
</html>
