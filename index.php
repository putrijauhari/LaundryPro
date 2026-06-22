<?php
$siteName = 'LaundryPro';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $siteName; ?> | Solusi Laundry Modern</title>
  <meta name="description" content="Website laundry modern dengan dashboard admin, tracking pesanan, dan pembayaran online.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <header class="site-header">
    <nav class="nav-shell container">
      <a class="brand" href="index.php">LaundryPro</a>
      <ul class="nav-links">
        <li><a href="#services">Layanan</a></li>
        <li><a href="#pricing">Paket</a></li>
        <li><a href="#tracking">Tracking</a></li>
        <li><a href="#contact">Kontak</a></li>
      </ul>
      <div class="nav-actions">
        <a class="btn btn-secondary" href="views/auth/login.php">Masuk</a>
        <a class="btn btn-primary" href="views/auth/login.php">Daftar</a>
      </div>
    </nav>
  </header>

  <main>
    <section class="hero container">
      <div class="hero-copy">
        <p class="eyebrow">Laundry Modern • Cepat • Aman</p>
        <h1>Kelola laundry Anda dengan dashboard yang cepat, rapi, dan profesional.</h1>
        <p class="lead">Dari pemesanan, status cucian, pembayaran online, hingga laporan bulanan — semuanya tersedia dalam satu panel yang mudah digunakan.</p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="views/auth/login.php">Coba Demo</a>
          <a class="btn btn-secondary" href="views/user/order.php">Buat Pesanan</a>
          <a class="btn btn-secondary" href="#pricing">Lihat Paket</a>
        </div>
        <ul class="hero-points">
          <li>Tracking real-time</li>
          <li>Pembayaran Midtrans</li>
          <li>Dashboard admin & user</li>
        </ul>
      </div>
      <aside class="hero-card">
        <div class="mini-card glass-card">
          <span>Pesanan Hari Ini</span>
          <strong>128</strong>
          <small>+18% dari minggu lalu</small>
        </div>
        <div class="mini-card highlight-card">
          <span>Pendapatan</span>
          <strong>Rp 18.4 Juta</strong>
          <small>Target bulan ini tercapai 92%</small>
        </div>
        <div class="mini-card glass-card">
          <span>Status Aktif</span>
          <strong>96%</strong>
          <small>Pesanan siap diambil</small>
        </div>
      </aside>
    </section>

    <section class="section container" id="services">
      <div class="section-head">
        <p class="eyebrow">Fitur utama</p>
        <h2>Layanan yang dirancang untuk bisnis laundry modern</h2>
        <p>Semua modul utama tersedia untuk mendukung efisiensi operasional, pelanggan, dan laporan keuangan.</p>
      </div>
      <div class="cards-grid three-up">
        <article class="feature-card">
          <h3>Dashboard Admin</h3>
          <p>Ringkasan total pelanggan, transaksi, pendapatan, status pesanan, dan grafik penjualan.</p>
        </article>
        <article class="feature-card">
          <h3>Order & Tracking</h3>
          <p>Pesanan bisa langsung ditambahkan, diperbarui statusnya, dan dilacak oleh pelanggan dari dashboard user.</p>
        </article>
        <article class="feature-card">
          <h3>Pembayaran Online</h3>
          <p>Integrasi Midtrans memudahkan pembayaran QRIS, transfer bank, e-wallet, dan virtual account.</p>
        </article>
      </div>
    </section>

    <section class="section container" id="pricing">
      <div class="section-head">
        <p class="eyebrow">Paket layanan</p>
        <h2>Pilih paket yang sesuai kebutuhan pelanggan</h2>
      </div>
      <div class="cards-grid three-up">
        <article class="price-card">
          <h3>Reguler</h3>
          <p class="price">Rp 7.000<span>/kg</span></p>
          <ul>
            <li>Cuci + setrika</li>
            <li>Estimasi 24 jam</li>
            <li>Notifikasi status</li>
          </ul>
          <a class="btn btn-secondary full" href="views/auth/login.php">Pilih Paket</a>
        </article>
        <article class="price-card featured">
          <h3>Express</h3>
          <p class="price">Rp 10.000<span>/kg</span></p>
          <ul>
            <li>Proses 6-8 jam</li>
            <li>Prioritas antrian</li>
            <li>Gratis pengambilan</li>
          </ul>
          <a class="btn btn-primary full" href="views/auth/login.php">Pilih Paket</a>
        </article>
        <article class="price-card">
          <h3>Premium</h3>
          <p class="price">Rp 14.000<span>/kg</span></p>
          <ul>
            <li>Detergen premium</li>
            <li>Dry cleaning</li>
            <li>Invoice digital</li>
          </ul>
          <a class="btn btn-secondary full" href="views/auth/login.php">Pilih Paket</a>
        </article>
      </div>
    </section>

    <section class="section container" id="tracking">
      <div class="section-head two-column">
        <div>
          <p class="eyebrow">Tracking</p>
          <h2>Pelacakan pesanan yang jelas untuk pelanggan</h2>
          <p>Setiap tahap cicilan/pekerjaan dicatat sehingga pelanggan bisa mengikuti proses laundry dari awal sampai selesai.</p>
        </div>
        <div class="tracker-box">
          <div class="tracker-step done">Order diterima</div>
          <div class="tracker-step done">Sedang diproses</div>
          <div class="tracker-step active">Dicuci</div>
          <div class="tracker-step">Disetrika</div>
          <div class="tracker-step">Siap diambil</div>
        </div>
      </div>
    </section>

    <section class="section container" id="contact">
      <div class="contact-card">
        <div>
          <p class="eyebrow">Hubungi kami</p>
          <h2>Siap memulai sistem laundry digital Anda?</h2>
          <p>Gunakan tampilan admin dan user yang sudah disiapkan sebagai fondasi awal proyek Anda.</p>
        </div>
        <a class="btn btn-primary" href="views/auth/login.php">Buka Halaman Login</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <h3>LaundryPro</h3>
        <p>Platform laundry modern berbasis PHP, MySQL, dan Midtrans.</p>
      </div>
      <div>
        <h4>Menu</h4>
        <ul>
          <li><a href="#services">Layanan</a></li>
          <li><a href="#pricing">Paket</a></li>
          <li><a href="views/auth/login.php">Login</a></li>
          <li><a href="views/admin/dashboard.php">Admin</a></li>
          <li><a href="views/user/dashboard.php">User</a></li>
        </ul>
      </div>
      <div>
        <h4>Kontak</h4>
        <ul>
          <li>0812-3456-7890</li>
          <li>support@laundrypro.id</li>
          <li>Jl. Merdeka No. 20</li>
        </ul>
      </div>
    </div>
  </footer>

  <script src="assets/js/app.js"></script>
</body>
</html>
