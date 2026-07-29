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

function translatePaymentStatus(string $status): string
{
  $status = strtolower(trim($status));
  $map = [
    'settlement' => 'Terverifikasi',
    'pending' => 'Menunggu',
    'failed' => 'Ditolak',
  ];

  return $map[$status] ?? ucfirst($status);
}

$message = '';
$paymentToken = '';
$paymentPayload = null;
$selectedPaymentMethod = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $selectedOrderId = (int) ($_POST['order_id'] ?? 0);
  $selectedPaymentMethod = trim($_POST['payment_method'] ?? '');
  $selectedOrder = null;

  foreach ($unpaidOrders as $order) {
    if ((int) $order['id'] === $selectedOrderId) {
      $selectedOrder = $order;
      break;
    }
  }

  if ($selectedOrder && $selectedPaymentMethod) {
    $proofResult = savePaymentProofFile($_FILES['payment_proof'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
    if (!$proofResult['success']) {
      $message = $proofResult['message'];
    } else {
      $proofPath = $proofResult['path'];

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
          htmlspecialchars($selectedPaymentMethod),
          (float) $selectedOrder['total_price'],
          'pending',
          $proofPath
        );
      }
    }
  } else {
    if (!$selectedPaymentMethod) {
      $message = 'Pilih metode pembayaran terlebih dahulu.';
    } else {
      $message = 'Pesanan tidak ditemukan atau sudah dibayar.';
    }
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
  <style>
    .payment-method-group {
      margin-bottom: 16px;
    }
    .payment-method-label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--text);
    }
    .payment-method-options {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 8px;
    }
    .payment-option {
      position: relative;
      display: block;
    }
    .payment-option input[type="radio"] {
      position: absolute;
      opacity: 0;
      cursor: pointer;
    }
    .payment-option label {
      display: block;
      padding: 12px 16px;
      border: 2px solid #ddd;
      border-radius: 8px;
      cursor: pointer;
      text-align: center;
      font-size: 0.875rem;
      font-weight: 500;
      transition: all 0.2s;
      background: white;
    }
    .payment-option input[type="radio"]:checked + label {
      border-color: #3b82f6;
      background-color: rgba(59, 130, 246, 0.08);
      color: #1e40af;
    }
    .payment-option label:hover {
      border-color: #3b82f6;
    }
    .payment-details {
      margin-top: 20px;
      padding: 18px;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      background: #ffffff;
    }
    .payment-details h4 {
      margin: 0 0 12px 0;
      font-size: 1rem;
      font-weight: 600;
    }
    .payment-detail {
      display: none;
    }
    .payment-detail.active {
      display: block;
    }
    .payment-detail-grid {
      display: grid;
      gap: 12px;
    }
    .payment-card {
      padding: 12px 14px;
      border: 1px solid #d1d5db;
      border-radius: 10px;
      background: #f8fafc;
    }
    .payment-card strong {
      display: block;
      margin-bottom: 6px;
    }
    .payment-card img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      margin-top: 8px;
    }
    .payment-card.qris-card img {
      max-width: 220px;
      margin: 0 auto;
      display: block;
    }
  </style>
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
            <form class="login-form" method="post" action="payment.php" enctype="multipart/form-data">
              <label>Pesanan
                <select name="order_id" required>
                  <?php foreach ($unpaidOrders as $order): ?>
                    <option value="<?php echo (int) $order['id']; ?>">#<?php echo (int) $order['id']; ?> - <?php echo htmlspecialchars($order['package_name']); ?> - Rp <?php echo number_format((float) $order['total_price'], 0, ',', '.'); ?></option>
                  <?php endforeach; ?>
                </select>
              </label>

              <div class="payment-method-group">
                <span class="payment-method-label">Metode Pembayaran</span>
                <div class="payment-method-options">
                  <div class="payment-option">
                    <input type="radio" id="method-qris" name="payment_method" value="QRIS" required>
                    <label for="method-qris">🔲 QRIS</label>
                  </div>
                  <div class="payment-option">
                    <input type="radio" id="method-transfer" name="payment_method" value="Transfer Bank" required>
                    <label for="method-transfer">🏦 Transfer Bank</label>
                  </div>
                  <div class="payment-option">
                    <input type="radio" id="method-ewallet" name="payment_method" value="E-Wallet" required>
                    <label for="method-ewallet">📱 E-Wallet</label>
                  </div>
                  <div class="payment-option">
                    <input type="radio" id="method-va" name="payment_method" value="Virtual Account" required>
                    <label for="method-va">💳 Virtual Account</label>
                  </div>
                </div>
              </div>

              <div class="payment-details" id="payment-details">
                <h4>Detail Metode Pembayaran</h4>
                <div class="payment-detail payment-detail--qris" id="detail-qris">
                  <p>Pilih QRIS untuk membayar dengan aplikasi dompet digital. Gunakan pemindai QR pada aplikasi pembayaran Anda untuk memindai kode di bawah.</p>
                  <div class="payment-card qris-card">
                    <strong>QRIS</strong>
                    <p>Gunakan aplikasi dompet digital Anda untuk memindai kode QR berikut.</p>
                    <img src="../../images/qris.jpg" alt="Kode QRIS" />
                  </div>
                </div>
                <div class="payment-detail payment-detail--transfer" id="detail-transfer">
                  <p>Pilih transfer bank, lalu gunakan nomor rekening yang ditampilkan untuk menyelesaikan pembayaran.</p>
                  <div class="payment-card">
                    <strong>Pilih Bank</strong>
                    <select name="payment_detail" id="transfer-bank" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;">
                      <option value="BCA">BCA - 1234567890</option>
                      <option value="BNI">BNI - 0987654321</option>
                      <option value="BRI">BRI - 1122334455</option>
                      <option value="Mandiri">Mandiri - 5566778899</option>
                    </select>
                  </div>
                </div>
                <div class="payment-detail payment-detail--ewallet" id="detail-ewallet">
                  <p>Pilih e-wallet yang Anda gunakan untuk pembayaran cepat.</p>
                  <div class="payment-detail-grid">
                    <label class="payment-card">
                      <input type="radio" name="payment_detail" value="GoPay" style="margin-right:8px;"> GoPay
                    </label>
                    <label class="payment-card">
                      <input type="radio" name="payment_detail" value="OVO" style="margin-right:8px;"> OVO
                    </label>
                    <label class="payment-card">
                      <input type="radio" name="payment_detail" value="Dana" style="margin-right:8px;"> Dana
                    </label>
                  </div>
                </div>
                <div class="payment-detail payment-detail--va" id="detail-va">
                  <p>Pilih virtual account yang ingin Anda gunakan untuk pembayaran.</p>
                  <div class="payment-card">
                    <select name="payment_detail" id="va-provider" style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;">
                      <option value="BCA VA">BCA VA - 70001</option>
                      <option value="Mandiri VA">Mandiri VA - 88888</option>
                      <option value="BNI VA">BNI VA - 90001</option>
                    </select>
                  </div>
                </div>
              </div>

              <div style="margin-top: 18px;">
                <label style="display:block; margin-bottom: 10px; font-weight:600;">Unggah Bukti Pembayaran (opsional)</label>
                <input type="file" name="payment_proof" accept="image/jpeg,image/png,application/pdf" />
                <p style="margin: 8px 0 0; color: var(--muted); font-size: .92rem;">File JPG/PNG/PDF maksimal 5MB.</p>
              </div>
              <button class="btn btn-primary" type="submit" style="margin-top:12px;">Buat Token Pembayaran</button>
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
          </ul>
        </article>
      </section>

      <section class="table-card" style="margin-top: 18px;">
        <h3 style="margin-top:0;">Riwayat pembayaran</h3>
        <table>
          <thead><tr><th>Pesanan</th><th>Paket</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Bukti</th><th>Tanggal</th></tr></thead>
          <tbody>
            <?php foreach ($paymentHistory as $payment): ?>
              <tr>
                <td><?php echo (int) $payment['order_id']; ?></td>
                <td><?php echo htmlspecialchars($payment['package_name']); ?></td>
                <td><?php echo htmlspecialchars($payment['payment_method'] ?? '-'); ?></td>
                <td>Rp <?php echo number_format((float) $payment['amount'], 0, ',', '.'); ?></td>
                <td><span class="badge <?php echo $payment['payment_status'] === 'settlement' ? 'ok' : 'warn'; ?>"><?php echo htmlspecialchars(translatePaymentStatus($payment['payment_status'] ?? '')); ?></span></td>
                <td>
                  <?php if (!empty($payment['proof_file'])): ?>
                    <a href="../../<?php echo htmlspecialchars($payment['proof_file']); ?>" target="_blank">Lihat</a>
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($payment['payment_date']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
  <script src="../../assets/js/app.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.querySelector('.login-form');
      const details = document.getElementById('payment-details');
      const qrisDetail = document.getElementById('detail-qris');
      const transferDetail = document.getElementById('detail-transfer');
      const ewalletDetail = document.getElementById('detail-ewallet');
      const vaDetail = document.getElementById('detail-va');
      const paymentRadios = document.querySelectorAll('input[name="payment_method"]');

      const hideAllDetails = () => {
        qrisDetail.classList.remove('active');
        transferDetail.classList.remove('active');
        ewalletDetail.classList.remove('active');
        vaDetail.classList.remove('active');
      };

      const showDetail = (method) => {
        hideAllDetails();
        if (method === 'QRIS') {
          qrisDetail.classList.add('active');
        } else if (method === 'Transfer Bank') {
          transferDetail.classList.add('active');
        } else if (method === 'E-Wallet') {
          ewalletDetail.classList.add('active');
        } else if (method === 'Virtual Account') {
          vaDetail.classList.add('active');
        }
      };

      paymentRadios.forEach((radio) => {
        radio.addEventListener('change', () => {
          showDetail(radio.value);
        });
      });

      const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
      if (selectedMethod) {
        showDetail(selectedMethod.value);
      }

      if (form) {
        form.addEventListener('submit', (e) => {
          const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
          if (!paymentMethod) {
            e.preventDefault();
            alert('Pilih metode pembayaran terlebih dahulu');
          }
        });
      }
    });
  </script>
</body>
</html>
