<?php
require_once __DIR__ . '/../../controllers/PackageController.php';
require_once __DIR__ . '/../../config/database.php';

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'user') {
    header('Location: ../auth/login.php');
    exit;
}

$packages = getPackages();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    initSchema();
    $connection = getConnection();
    $packageId = (int) ($_POST['package_id'] ?? 0);
    $weight = (float) ($_POST['weight'] ?? 0);
    $package = $connection->query("SELECT price_per_kg FROM packages WHERE id=$packageId")->fetch_assoc();
    $total = $package ? (float) $package['price_per_kg'] * $weight : 0;

    $stmt = $connection->prepare('INSERT INTO orders (user_id, package_id, weight, total_price, status) VALUES (?, ?, ?, ?, "menunggu")');
    $stmt->bind_param('iidd', $_SESSION['user_id'], $packageId, $weight, $total);
    $stmt->execute();
    $stmt->close();
    $connection->close();

    $message = 'Pesanan berhasil dibuat.';
}

$pageTitle = 'Buat Pesanan';

$lastOrderId = null;
if ($message && $_SERVER['REQUEST_METHOD'] === 'POST') {
    initSchema();
    $connection = getConnection();
    $lastOrder = $connection->query("SELECT id FROM orders WHERE user_id={$_SESSION['user_id']} ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
    $lastOrderId = $lastOrder ? (int)$lastOrder['id'] : null;
    $connection->close();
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
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a class="active" href="order.php">Buat Pesanan</a></li>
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
          <p class="eyebrow">Pesanan</p>
          <h1 style="font-size:1.8rem; margin:4px 0 0; letter-spacing:-0.04em;">Buat pesanan laundry</h1>
        </div>
      </div>

      <?php if ($message): ?>
        <div class="chip" style="margin-bottom: 10px; background: rgba(52,168,83,0.08); color: #166534; border-color: rgba(52,168,83,0.2);"><?php echo htmlspecialchars($message); ?></div>
        <?php if ($lastOrderId): ?>
          <div style="margin-bottom: 20px; padding: 15px; background: rgba(59,130,246,0.08); border: 1px solid rgba(59,130,246,0.2); border-radius: 8px;">
            <p style="margin: 0 0 10px 0; color: #1e3a8a;"><strong>Pesanan #<?php echo $lastOrderId; ?> berhasil dibuat!</strong></p>
            <p style="margin: 0 0 15px 0; color: #3b82f6;">Silakan lanjutkan ke pembayaran untuk menyelesaikan pesanan Anda.</p>
            <a href="payment.php" class="btn btn-primary" style="display: inline-block;">Lanjutkan ke Pembayaran</a>
          </div>
        <?php endif; ?>
      <?php endif; ?>

      <section class="grid-2">
        <article class="table-card">
          <h3 style="margin-top:0;">Pilih Paket</h3>
          <form class="login-form" method="post" action="order.php">
            <label>Paket
              <select name="package_id" required>
                <?php foreach ($packages as $pkg): ?>
                  <option value="<?php echo (int) $pkg['id']; ?>"><?php echo htmlspecialchars($pkg['name']); ?> - Rp <?php echo number_format((float) $pkg['price_per_kg'], 0, ',', '.'); ?>/kg</option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>Berat (kg)
              <input type="number" name="weight" step="0.1" min="1" value="3" required>
            </label>
            <button class="btn btn-primary" type="submit">Simpan Pesanan</button>
          </form>
        </article>

        <article class="task-card">
          <h3 style="margin-top:0;">Daftar Paket</h3>
          <ul style="padding-left: 16px; color: var(--muted); line-height: 1.6;">
            <?php foreach ($packages as $pkg): ?>
              <li><strong><?php echo htmlspecialchars($pkg['name']); ?></strong> — Rp <?php echo number_format((float) $pkg['price_per_kg'], 0, ',', '.'); ?>/kg<br><?php echo htmlspecialchars($pkg['description']); ?></li>
            <?php endforeach; ?>
          </ul>
        </article>
      </section>
    </main>
  </div>
  <script src="../../assets/js/app.js"></script>
</body>
</html>
