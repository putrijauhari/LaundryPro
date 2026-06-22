<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/PaymentController.php';

$runSetup = isset($_POST['run_setup']);
$message = '';
$error = '';
$setupFlagFile = __DIR__ . '/.setup-complete';

if ($runSetup) {
    try {
        initSchema();
        seedDemoUsers();
        ensurePaymentSchema();
    file_put_contents($setupFlagFile, 'installed=' . date('c'));
        $message = 'Setup berhasil. Database, tabel, dan data demo sudah siap dipakai.';
    header('Location: ' . appUrl('views/auth/login.php?setup=success'));
    exit;
    } catch (Throwable $throwable) {
        $error = $throwable->getMessage();
    }
}

$installed = file_exists($setupFlagFile);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Setup LaundryPro</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <main class="container" style="padding: 48px 0; max-width: 840px;">
    <section class="contact-card" style="display:block;">
      <p class="eyebrow">Installer</p>
      <h1 style="font-size: clamp(2rem, 5vw, 3.2rem); letter-spacing:-0.04em; margin:0 0 12px;">Siapkan LaundryPro dalam satu klik</h1>
      <p>Halaman ini akan membuat database <strong>laundry_db</strong>, tabel utama, dan data demo agar aplikasi langsung bisa dipakai.</p>

      <?php if ($installed && !$message && !$error): ?>
        <div class="chip" style="margin: 16px 0; background: rgba(52,168,83,0.08); color: #166534; border-color: rgba(52,168,83,0.2);">
          Instalasi sudah selesai. Anda bisa langsung buka website dan login.
        </div>
      <?php endif; ?>

      <?php if ($message): ?>
        <div class="chip" style="margin: 16px 0; background: rgba(52,168,83,0.08); color: #166534; border-color: rgba(52,168,83,0.2);">
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="chip" style="margin: 16px 0; background: rgba(207,69,0,0.08); color: #a94b0e; border-color: rgba(207,69,0,0.18);">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="post" style="display:flex; gap:12px; flex-wrap:wrap; margin-top: 18px;">
        <button class="btn btn-primary" type="submit" name="run_setup" value="1">Jalankan Setup</button>
        <a class="btn btn-secondary" href="index.php">Buka Website</a>
        <a class="btn btn-secondary" href="views/auth/login.php">Ke Login</a>
      </form>

      <div style="margin-top: 22px; color: var(--muted); line-height: 1.7;">
        <p><strong>Akun demo:</strong></p>
        <p>Admin: admin@laundrypro.id / admin123</p>
        <p>User: user@laundrypro.id / user123</p>
      </div>
    </section>
  </main>
</body>
</html>
