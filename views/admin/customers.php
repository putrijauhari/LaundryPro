<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

initSchema();
seedDemoUsers();
$connection = getConnection();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '123456';

    if ($name !== '' && $email !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $connection->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')");
        $stmt->bind_param('ssss', $name, $email, $phone, $hash);
        $stmt->execute();
        $stmt->close();
        $message = 'Pelanggan berhasil ditambahkan.';
    }
}

$result = $connection->query("SELECT id, name, email, phone, created_at FROM users WHERE role='user' ORDER BY created_at DESC");
$customers = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$connection->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajemen Pelanggan</title>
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
        <li><a class="active" href="customers.php">Pelanggan</a></li>
        <li><a href="packages.php">Paket</a></li>
        <li><a href="orders.php">Pesanan</a></li>
        <li><a href="payments.php">Pembayaran</a></li>
        <li><a href="reports.php">Laporan</a></li>
        <li><a href="settings.php">Pengaturan</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Data Master</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Manajemen pelanggan</h1></div></div>
      <?php if ($message): ?><div class="chip" style="margin-bottom:10px;background:rgba(52,168,83,0.08);color:#166534;border-color:rgba(52,168,83,0.2);"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
      <section class="grid-2">
        <article class="table-card">
          <h3 style="margin-top:0;">Daftar pelanggan</h3>
          <table>
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Terdaftar</th></tr></thead>
            <tbody>
              <?php foreach ($customers as $customer): ?>
                <tr>
                  <td><?php echo htmlspecialchars($customer['name']); ?></td>
                  <td><?php echo htmlspecialchars($customer['email']); ?></td>
                  <td><?php echo htmlspecialchars($customer['phone'] ?? '-'); ?></td>
                  <td><?php echo htmlspecialchars($customer['created_at']); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </article>
        <article class="task-card">
          <h3 style="margin-top:0;">Tambah pelanggan</h3>
          <form class="login-form" method="post">
            <label>Nama<input name="name" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>Telepon<input name="phone"></label>
            <label>Password awal<input name="password" value="123456"></label>
            <button class="btn btn-primary" type="submit">Simpan</button>
          </form>
        </article>
      </section>
    </main>
  </div>
</body>
</html>
