<?php
require_once __DIR__ . '/../../controllers/OrderController.php';

session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$stats = getDashboardStats();
$userSummaries = getOrdersByUserSummary();
$dailySummaries = getDailyOrderSummary();
$orderTotals = getOrderTotals();
$monthly = getMonthlyRevenueSummary();
$dailyTotalBelanja = array_sum(array_column($dailySummaries, 'total_revenue'));
$monthlyTotalBelanja = array_sum(array_column($monthly, 'revenue'));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/styles.css">
  <style>
    .report-header {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 12px;
      align-items: center;
      margin-bottom: 20px;
    }
    .report-actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .print-button {
      background: #2d3748;
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 999px;
      cursor: pointer;
      text-decoration: none;
    }
    .report-summary-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(180px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }
    .report-summary-card {
      border-radius: 24px;
      padding: 18px;
      background: #fff;
      box-shadow: 0 12px 30px rgba(0,0,0,0.05);
    }
    .report-summary-card .label {
      color: var(--muted);
      font-size: .88rem;
      margin-bottom: 8px;
    }
    .report-summary-card .value {
      font-size: 1.75rem;
      font-weight: 700;
    }
    .report-table-card {
      margin-bottom: 24px;
    }
    .report-table-card table {
      width: 100%;
      border-collapse: collapse;
    }
    .report-table-card th,
    .report-table-card td {
      padding: 12px 14px;
      border-bottom: 1px solid rgba(20,20,19,.08);
      text-align: left;
    }
    .report-table-card th {
      background: rgba(242, 244, 248, 0.9);
      font-weight: 700;
    }
    .report-table-card tr:last-child td {
      border-bottom: none;
    }
    @media print {
      body {
        background: #fff;
        color: #000;
      }
      .sidebar, .print-button, .topbar, .report-actions {
        display: none !important;
      }
      .dashboard-shell {
        display: block;
      }
      .main-panel {
        padding: 0;
      }
      .report-summary-grid,
      .stats-grid {
        grid-template-columns: 1fr !important;
      }
      .report-table-card {
        page-break-inside: avoid;
      }
      table {
        font-size: 12pt;
      }
    }
  </style>
</head>
<body>
  <div class="dashboard-shell">
    <aside class="sidebar">
      <a class="brand" href="../../index.php">LaundryPro</a>
      <p style="color: rgba(255,255,255,0.7);">Admin Panel</p>
      <nav><ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="customers.php">Pelanggan</a></li>
        <li><a href="packages.php">Paket</a></li>
        <li><a href="orders.php">Pesanan</a></li>
        <li><a href="payments.php">Pembayaran</a></li>
        <li><a class="active" href="reports.php">Laporan</a></li>
        <li><a href="settings.php">Pengaturan</a></li>
        <li><a href="../auth/logout.php">Keluar</a></li>
      </ul></nav>
    </aside>
    <main class="main-panel">
      <div class="report-header">
        <div>
          <p class="eyebrow">Analitik</p>
          <h1 style="font-size:1.8rem;margin:4px 0 0;letter-spacing:-0.04em;">Laporan operasional</h1>
        </div>
        <div class="report-actions">
          <button class="print-button" type="button" onclick="window.print()">Cetak Laporan</button>
        </div>
      </div>

      <section class="report-summary-grid">
        <article class="report-summary-card">
          <div class="label">Total Pelanggan</div>
          <div class="value"><?php echo number_format($stats['customers'], 0, ',', '.'); ?></div>
        </article>
        <article class="report-summary-card">
          <div class="label">Total Pesanan</div>
          <div class="value"><?php echo number_format((int) $orderTotals['total_orders'], 0, ',', '.'); ?></div>
        </article>
        <article class="report-summary-card">
          <div class="label">Total Pendapatan</div>
          <div class="value">Rp <?php echo number_format((float) $orderTotals['total_revenue'], 0, ',', '.'); ?></div>
        </article>
        <article class="report-summary-card">
          <div class="label">Pesanan Hari Ini</div>
          <div class="value"><?php echo number_format($stats['orders_today'], 0, ',', '.'); ?></div>
        </article>
      </section>

      <section class="report-table-card">
        <div class="panel-head" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
          <h3>Ringkasan Akun User</h3>
          <span style="color: var(--muted);">Menampilkan pelanggan berorder</span>
        </div>
        <table>
          <thead>
            <tr>
              <th>Nama Pelanggan</th>
              <th>Email</th>
              <th>Total Order</th>
              <th>Total Belanja</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($userSummaries) === 0): ?>
              <tr><td colspan="4">Belum ada pesanan dari akun user.</td></tr>
            <?php else: ?>
              <?php foreach ($userSummaries as $user): ?>
                <tr>
                  <td><?php echo htmlspecialchars($user['name']); ?></td>
                  <td><?php echo htmlspecialchars($user['email']); ?></td>
                  <td><?php echo number_format((int) $user['total_orders'], 0, ',', '.'); ?></td>
                  <td>Rp <?php echo number_format((float) $user['total_spent'], 0, ',', '.'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </section>

      <section class="report-table-card">
        <div class="panel-head" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
          <h3>Ringkasan Per Hari</h3>
          <span style="color: var(--muted);">Tanggal order dan pendapatan</span>
        </div>
        <table>
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Total Order</th>
              <th>Total Belanja</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($dailySummaries) === 0): ?>
              <tr><td colspan="3">Belum ada order harian.</td></tr>
            <?php else: ?>
              <?php foreach ($dailySummaries as $day): ?>
                <tr>
                  <td><?php echo htmlspecialchars($day['order_date']); ?></td>
                  <td><?php echo number_format((int) $day['total_orders'], 0, ',', '.'); ?></td>
                  <td>Rp <?php echo number_format((float) $day['total_revenue'], 0, ',', '.'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
          <?php if (count($dailySummaries) > 0): ?>
          <tfoot>
            <tr>
              <td><strong>Total Keseluruhan</strong></td>
              <td></td>
              <td><strong>Rp <?php echo number_format((float) $dailyTotalBelanja, 0, ',', '.'); ?></strong></td>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </section>

      <section class="report-table-card">
        <div class="panel-head" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
          <h3>Ringkasan Bulanan Terakhir</h3>
          <span style="color: var(--muted);">6 bulan terakhir</span>
        </div>
        <table>
          <thead><tr><th>Periode</th><th>Total Order</th><th>Total Belanja</th></tr></thead>
          <tbody>
            <?php if (count($monthly) === 0): ?>
              <tr><td colspan="3">Belum ada data bulanan.</td></tr>
            <?php else: ?>
              <?php foreach ($monthly as $row): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['period']); ?></td>
                  <td><?php echo number_format((int) $row['total_orders'], 0, ',', '.'); ?></td>
                  <td>Rp <?php echo number_format((float) $row['revenue'], 0, ',', '.'); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
          <?php if (count($monthly) > 0): ?>
          <tfoot>
            <tr>
              <td><strong>Total Keseluruhan</strong></td>
              <td></td>
              <td><strong>Rp <?php echo number_format((float) $monthlyTotalBelanja, 0, ',', '.'); ?></strong></td>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </section>
    </main>
  </div>
</body>
</html>
