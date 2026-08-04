<?php
require_once __DIR__ . '/../../controllers/OrderController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $result = updateOrderStatus($orderId, $status);
    $message = $result['message'];
    $messageType = $result['success'] ? 'success' : 'error';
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
  <style>
    .btn-small {
      padding: 6px 12px;
      font-size: 0.875rem;
      margin: 2px;
    }
    .btn-confirm {
      background-color: #34a853;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      padding: 6px 12px;
      font-size: 0.875rem;
      transition: background-color 0.2s;
    }
    .btn-confirm:hover {
      background-color: #2d8e47;
    }
    .btn-confirm:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }
    .alert {
      padding: 12px 16px;
      border-radius: 8px;
      margin-bottom: 16px;
    }
    .alert-success {
      background-color: rgba(52, 168, 83, 0.1);
      color: #166534;
      border: 1px solid rgba(52, 168, 83, 0.2);
    }
    .alert-error {
      background-color: rgba(239, 68, 68, 0.1);
      color: #991b1b;
      border: 1px solid rgba(239, 68, 68, 0.2);
    }
  </style>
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

      <div id="notificationArea"></div>

      <section class="table-card">
        <h3 style="margin-top:0;">Daftar pesanan terbaru</h3>
        <table>
          <thead>
            <tr><th>ID</th><th>Pelanggan</th><th>Paket</th><th>Berat</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td><?php echo (int) $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['name']); ?></td>
                <td><?php echo htmlspecialchars($order['package_name']); ?></td>
                <td><?php echo number_format((float) $order['weight'], 2, ',', '.'); ?> kg</td>
                <td>Rp <?php echo number_format((float) $order['total_price'], 0, ',', '.'); ?></td>
                <td><span class="badge <?php echo $order['status'] === 'selesai' ? 'ok' : ($order['status'] === 'ditolak' ? 'danger' : 'warn'); ?>"><?php echo htmlspecialchars($order['status'] === 'ditolak' ? 'Pesanan ditolak' : ucfirst($order['status'])); ?></span></td>
                <td>
                  <form method="post" style="display:inline-block; margin:0;">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="order_id" value="<?php echo (int) $order['id']; ?>">
                    <select name="status" onchange="this.form.submit()" style="padding:6px 8px; border-radius:6px; border:1px solid #ddd; font-size:0.9rem;">
                      <?php $statuses = ['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'diproses' => 'Diproses', 'dicuci' => 'Dicuci', 'disetrika' => 'Disetrika', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'ditolak' => 'Tolak']; ?>
                      <?php foreach ($statuses as $value => $label): ?>
                        <option value="<?php echo $value; ?>"<?php echo $order['status'] === $value ? ' selected' : ''; ?>><?php echo htmlspecialchars($label); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>

  <script>
    function confirmOrder(orderId) {
      if (!confirm('Apakah Anda yakin ingin mengkonfirmasi pesanan #' + orderId + '?')) {
        return;
      }

      const button = event.target;
      button.disabled = true;
      button.textContent = 'Memproses...';

      fetch('orders.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=confirm_order&order_id=' + orderId
      })
      .then(response => response.json())
      .then(data => {
        const notificationArea = document.getElementById('notificationArea');
        const alertDiv = document.createElement('div');
        
        if (data.success) {
          alertDiv.className = 'alert alert-success';
          alertDiv.textContent = data.message;
          // Reload page setelah 1.5 detik untuk update status
          setTimeout(() => {
            location.reload();
          }, 1500);
        } else {
          alertDiv.className = 'alert alert-error';
          alertDiv.textContent = data.message;
          button.disabled = false;
          button.textContent = 'Konfirmasi';
        }
        
        notificationArea.innerHTML = '';
        notificationArea.appendChild(alertDiv);
        
        // Hide notification setelah 5 detik
        setTimeout(() => {
          alertDiv.style.opacity = '0';
          alertDiv.style.transition = 'opacity 0.3s ease';
        }, 5000);
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengkonfirmasi pesanan');
        button.disabled = false;
        button.textContent = 'Konfirmasi';
      });
    }
  </script>
</body>
</html>
