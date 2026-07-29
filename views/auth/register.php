<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

session_start();

$regMessage = '';
$regStatus = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($password !== $passwordConfirm) {
        $regMessage = 'Password dan konfirmasi tidak cocok.';
        $regStatus = 'error';
    } else {
        $result = registerUser($name, $email, $password, $phone);
        $regMessage = $result['message'];
        $regStatus = $result['success'] ? 'success' : 'error';

        if ($result['success']) {
            header('Location: ' . ($result['redirect'] ?? 'login.php?registered=1'));
            exit;
        }
    }
}

$pageTitle = 'Daftar - LaundryPro';
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $pageTitle; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500,600,700,800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/styles.css?v=20260712-register">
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
        <p class="eyebrow">Daftar</p>
        <h1 style="font-size: 2.1rem;">Buat akun pelanggan</h1>
        <p>Daftar untuk membuat akun pelanggan agar bisa melakukan pemesanan dan melihat status pesanan.</p>

        <?php if ($regMessage): ?>
          <div class="chip" style="margin-top:10px; background: <?php echo $regStatus === 'success' ? 'rgba(52,168,83,0.08)' : 'rgba(207,69,0,0.08)'; ?>; color: <?php echo $regStatus === 'success' ? '#166534' : '#a94b0e'; ?>; border-color: <?php echo $regStatus === 'success' ? 'rgba(52,168,83,0.2)' : 'rgba(207,69,0,0.18)'; ?>;">
            <?php echo htmlspecialchars($regMessage); ?>
          </div>
        <?php endif; ?>

        <form class="login-form" method="post" action="register.php">
          <label>
            Nama lengkap
            <input type="text" name="name" value="" required>
          </label>
          <label>
            Email
            <input type="email" name="email" value="" required>
          </label>
          <label>
            No. HP (opsional)
            <input type="text" name="phone" value="">
          </label>
          <label>
            Password
            <input type="password" name="password" required>
          </label>
          <label>
            Konfirmasi Password
            <input type="password" name="password_confirm" required>
          </label>
          <div class="form-row" style="gap:8px;">
            <button class="btn btn-primary" type="submit">Daftar</button>
            <a class="btn btn-secondary" href="login.php">Sudah punya akun? Masuk</a>
          </div>
        </form>
      </div>
    </section>
  </main>
</body>

</html>
