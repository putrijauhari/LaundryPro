<?php
require_once __DIR__ . '/../../controllers/OrderController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'user') {
    header('Location: ../auth/login.php');
    exit;
}

$orders = getUserOrders((int) $_SESSION['user_id']);
$currentOrder = $orders[0] ?? null;
$trackerMap = [
    'menunggu' => 1,
    'diterima' => 2,
    'diproses' => 3,
    'dicuci' => 4,
    'disetrika' => 5,
    'dikirim' => 6,
    'selesai' => 7,
    'ditolak' => 0,
];
$currentStatus = strtolower((string) ($currentOrder['status'] ?? 'menunggu'));
$currentStep = $trackerMap[$currentStatus] ?? 1;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tracking Laundry</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
  <div class="dashboard-shell">
    <aside class="sidebar">
      <a class="brand" href="../../index.php">LaundryPro</a>
      <p style="color: rgba(255,255,255,0.7);">User Panel</p>
      <nav><ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="order.php">Buat Pesanan</a></li>
        <li><a class="active" href="tracking.php">Tracking</a></li>
        <li><a href="payment.php">Pembayaran</a></li>
        <li><a href="profile.php">Profil</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Tracking</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Pantau status laundry</h1></div></div>
      <section class="grid-2">
        <article class="table-card">
          <h3 style="margin-top:0;">Status pesanan terbaru</h3>
          <?php if ($currentOrder): ?>
            <p><strong>Order:</strong> #<?php echo (int) $currentOrder['id']; ?></p>
            <p><strong>Paket:</strong> <?php echo htmlspecialchars($currentOrder['package_name']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($currentOrder['status'] === 'ditolak' ? 'Pesanan ditolak' : ucfirst($currentOrder['status'])); ?></p>
          <?php else: ?>
            <p>Belum ada pesanan.</p>
          <?php endif; ?>
        </article>
        <article class="tracker-box">
          <?php if ($currentStatus === 'ditolak'): ?>
            <div class="tracker-step active" style="width:100%;">Pesanan Anda telah ditolak oleh admin.</div>
          <?php else: ?>
            <div class="tracker-step <?php echo $currentStep >= 1 ? 'done' : ''; ?>">Pesanan diterima</div>
            <div class="tracker-step <?php echo $currentStep >= 2 ? 'done' : ''; ?>">Sedang diproses</div>
            <div class="tracker-step <?php echo $currentStep >= 3 ? 'done' : ''; ?> <?php echo $currentStep === 3 ? 'active' : ''; ?>">Dicuci</div>
            <div class="tracker-step <?php echo $currentStep >= 4 ? 'done' : ''; ?> <?php echo $currentStep === 4 ? 'active' : ''; ?>">Disetrika</div>
            <div class="tracker-step <?php echo $currentStep >= 5 ? 'done' : ''; ?> <?php echo $currentStep === 5 ? 'active' : ''; ?>">Siap diambil</div>
            <div class="tracker-step <?php echo $currentStep >= 6 ? 'done' : ''; ?> <?php echo $currentStep === 6 ? 'active' : ''; ?>">Dikirim</div>
            <div class="tracker-step <?php echo $currentStep >= 7 ? 'done' : ''; ?> <?php echo $currentStep === 7 ? 'active' : ''; ?>">Selesai</div>
          <?php endif; ?>
        </article>
      </section>
    </main>
  </div>
  <script src="../../assets/js/app.js"></script>
</body>
</html>
