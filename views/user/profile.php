<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../controllers/AuthController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'user') {
    header('Location: ../auth/login.php');
    exit;
}

initSchema();
$connection = getConnection();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $stmt = $connection->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?');
    $stmt->bind_param('ssi', $name, $phone, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();
    $message = 'Profil berhasil diperbarui.';

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => $message]);
        $connection->close();
        exit;
    }
}

$stmt = $connection->prepare('SELECT name, email, phone FROM users WHERE id = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$connection->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil</title>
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
        <li><a href="tracking.php">Tracking</a></li>
        <li><a href="payment.php">Pembayaran</a></li>
        <li><a class="active" href="profile.php">Profil</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="topbar"><div><p class="eyebrow">Profil</p><h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Profil pelanggan</h1></div></div>
      <?php if ($message): ?><div class="chip" style="margin-bottom:10px;background:rgba(52,168,83,0.08);color:#166534;border-color:rgba(52,168,83,0.2);"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
      <section class="table-card" style="max-width:720px;">
        <form class="login-form" method="post" id="profile-form">
          <label>Nama<input id="profile-name" name="name" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>"></label>
          <label>Email<input value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled></label>
          <label>Telepon<input id="profile-phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"></label>
          <button class="btn btn-primary" type="submit" id="save-profile-btn">Simpan profil</button>
          <p id="autosave-note" style="margin-top: 10px; color: var(--muted); font-size: 0.95rem;">Perubahan akan tersimpan otomatis saat Anda berhenti mengetik. Tombol ini tetap dapat digunakan.</p>
        </form>
      </section>
    </main>
  </div>
  <script src="../../assets/js/app.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('profile-form');
      const nameInput = document.getElementById('profile-name');
      const phoneInput = document.getElementById('profile-phone');
      const saveButton = document.getElementById('save-profile-btn');
      let timeoutId;

      const messageChip = document.createElement('div');
      messageChip.className = 'chip';
      messageChip.style.display = 'none';
      messageChip.style.marginTop = '10px';
      messageChip.style.background = 'rgba(52,168,83,0.08)';
      messageChip.style.color = '#166534';
      messageChip.style.borderColor = 'rgba(52,168,83,0.2)';
      form.insertAdjacentElement('afterend', messageChip);

      const saveProfile = () => {
        clearTimeout(timeoutId);
        form.requestSubmit();
      };

      const scheduleSave = () => {
        if (timeoutId) clearTimeout(timeoutId);
        timeoutId = setTimeout(saveProfile, 800);
      };

      nameInput.addEventListener('input', scheduleSave);
      phoneInput.addEventListener('input', scheduleSave);

      saveButton.addEventListener('click', (event) => {
        event.preventDefault();
        saveProfile();
      });
    });
  </script>
</body>
</html>
