<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

session_start();

$loginMessage = '';
$loginStatus = '';

if (isset($_GET['setup']) && $_GET['setup'] === 'success') {
  $loginMessage = 'Setup selesai. Silakan masuk menggunakan akun demo.';
  $loginStatus = 'success';
}

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
  $loginMessage = 'Pendaftaran berhasil. Silakan masuk menggunakan akun Anda.';
  $loginStatus = 'success';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $result = loginUser($_POST['email'] ?? '', $_POST['password'] ?? '', $_POST['role'] ?? '');
  $loginMessage = $result['message'];
  $loginStatus = $result['success'] ? 'success' : 'error';

  if ($result['success']) {
    header('Location: ' . $result['redirect']);
    exit;
  }
}

$pageTitle = 'Masuk ke LaundryPro';
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $pageTitle; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500,600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/styles.css?v=20260712-login-text">
  <style>
    .chip-row {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  margin-bottom: 250px;

}

  </style>
</head>

<body>
  <main class="auth-layout">
    <section class="auth-panel primary" style="background:
      linear-gradient(180deg, rgba(12, 12, 10, 0.10), rgba(12, 12, 10, 0.45)),
      url('<?php echo appUrl('images/1.jpeg'); ?>') center/cover no-repeat;">
      <div class="auth-brand">
        <a class="brand" href="../../index.php">LaundryPro</a>
      </div>
      <div class="auth-card">
        <p class="eyebrow">Akses sistem</p>
        <h1 style="font-size: 2.9rem; line-height: 1.08; font-weight: 600; margin-bottom: 8px;">Selamat datang di panel laundry modern.</h1>
        <div class="chip-row">
          <span class="chip">Admin dashboard</span>
          <span class="chip">User dashboard</span>
          <span class="chip">Payment gateway</span>
        </div>
      </div>
    </section>

    <section class="auth-panel secondary">
      <div class="auth-card">
        <p class="eyebrow">Login</p>
        <h1 style="font-size: 2.1rem; line-height: 1.12; font-weight: 500; margin-bottom: 8px;">Masuk ke akun Anda</h1>
        <p>Silakan masuk menggunakan email dan kata sandi untuk melanjutkan ke dashboard LaundryPro..</p>

        <?php if ($loginMessage): ?>
          <div class="chip"
            style="margin-top: 10px; background: <?php echo $loginStatus === 'success' ? 'rgba(52,168,83,0.08)' : 'rgba(207,69,0,0.08)'; ?>; color: <?php echo $loginStatus === 'success' ? '#166534' : '#a94b0e'; ?>; border-color: <?php echo $loginStatus === 'success' ? 'rgba(52,168,83,0.2)' : 'rgba(207,69,0,0.18)'; ?>;">
            <?php echo htmlspecialchars($loginMessage); ?>
          </div>
        <?php endif; ?>

        <form class="login-form" method="post" action="login.php">
          <label>
            Email
            <input type="email" name="email" value="admin@laundrypro.id" required>
          </label>
          <label>
            Password
            <input type="password" name="password" value="admin123" required>
          </label>
          <label>
            Masuk sebagai
            <select name="role">
              <option value="admin">Admin</option>
              <option value="user">User</option>
            </select>
          </label>
          <div class="form-row">
            <label style="display:flex; flex-direction:row; align-items:center; gap:8px;">
              <input type="checkbox" checked>
              Ingat saya
            </label>
            <a href="mailto:support@laundrypro.id">Lupa password?</a>
          </div>
          <button class="btn btn-primary" type="submit">Masuk</button>
          <a class="btn btn-secondary" href="../user/dashboard.php">Lihat dashboard user</a>
          <a style="display:inline-block; margin-left:8px;" href="register.php">Belum punya akun? Daftar</a>
        </form>
      </div>
    </section>
  </main>
</body>

</html>