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
  <meta name="theme-color" content="#f5f1eb">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif']
          },
          colors: {
            brand: {
              beige: '#f5f1eb',
              orange: '#b45829',
              teal: '#0f6f73'
            }
          }
        }
      }
    }
  </script>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <main>
    <section class="relative w-full min-h-screen bg-[#FDFBF7] overflow-hidden flex flex-col" style="background-image: url('imaages/2.jpg'); background-size: cover; background-position: center;">
     <nav class="landing-nav fixed top-0 left-0 w-full z-50 bg-white shadow-md px-6 py-6 flex items-center justify-between">
        <a href="index.php" class="text-2xl font-bold text-slate-900">LaundryPro</a>

        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
          <a href="#services" class="transition hover:text-orange-700">Layanan</a>
          <a href="#pricing" class="transition hover:text-orange-700">Paket</a>
          <a href="#tracking" class="transition hover:text-orange-700">Tracking</a>
          <a href="#contact" class="transition hover:text-orange-700">Kontak</a>
        </div>

        <div class="flex items-center gap-4">
          <a href="views/auth/login.php" class="rounded-full border border-slate-900 px-4 py-2 text-sm font-medium text-slate-900 hover:bg-slate-900 hover:text-white transition">Masuk</a>
          <a href="views/auth/login.php" class="bg-slate-900 text-white px-5 py-2 rounded-full text-sm font-medium">Daftar</a>
        </div>
      </nav>

      <img src="images/3.jpeg" alt="Woman background" class=" absolute left-0 bottom-0 w-full lg:w h-[90%] object-cover object-center opacity-50 pointer-events-none z-0" />

      <main class="relative z-10 flex-1 max-w-7xl w-full mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
          <div>
            <p class="mb-3 text-xs font-extrabold tracking-[0.28em] text-[#b45829]">LAUNDRY MODERN • CEPAT • AMAN</p>
            <h1 class="max-w-2xl text-4xl font-extrabold leading-tight tracking-[-0.04em] text-zinc-950 sm:text-5xl lg:text-[4rem]">
              <span class="bg-gradient-to-r from-cyan-600 to-slate-900 bg-clip-text text-transparent">Kelola laundry Anda</span>
              dengan dashboard yang cepat, rapi, dan profesional.
            </h1>
            <p class="mt-5 max-w-xl text-base leading-7 text-zinc-700">
              Dari pemesanan, status cucian, pembayaran online, hingga laporan bulanan — semuanya tersedia dalam satu panel yang mudah digunakan.
            </p>
          </div>

          <div class="flex flex-wrap gap-3">
            <a href="views/auth/login.php" class="rounded-full bg-zinc-950 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-zinc-900/10 transition hover:-translate-y-0.5">Coba Demo</a>
            <a href="views/user/order.php" class="rounded-full border border-zinc-900 bg-white/70 px-5 py-3 text-sm font-semibold text-zinc-900 transition hover:-translate-y-0.5">Buat Pesanan</a>
            <a href="#pricing" class="rounded-full border border-zinc-900 bg-white/70 px-5 py-3 text-sm font-semibold text-zinc-900 transition hover:-translate-y-0.5">Lihat Paket</a>
          </div>
        </div>

        <div class="flex flex-col gap-5 items-end">
          <div class="backdrop-blur-xl bg-white/40 border border-white/60 shadow-[0_0_20px_rgba(6,182,212,0.12)] rounded-2xl p-5 w-full max-w-md items-end mt-20">
            <p class="text-sm text-zinc-700">Pesanan Hari Ini</p>
            <h3 class="mt-1 text-3xl font-extrabold tracking-tight text-zinc-900">128</h3>
            <span class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">+18% dari minggu lalu</span>
          </div>

          <div class="bg-slate-900/80 text-white backdrop-blur-xl border border-white/20 shadow-[0_0_24px_rgba(34,211,238,0.18)] rounded-2xl p-5 w-full max-w-md">
            <p class="text-sm text-cyan-100/80">Pendapatan</p>
            <h3 class="mt-1 text-3xl font-extrabold tracking-tight">Rp 18.4 Juta</h3>
            <span class="mt-2 inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-cyan-100">Target bulan ini tercapai 92%</span>
          </div>

          <div class="backdrop-blur-xl bg-white/40 border border-white/60 shadow-[0_0_20px_rgba(6,182,212,0.12)] rounded-2xl p-5 w-full max-w-md">
            <p class="text-sm text-zinc-700">Status Aktif</p>
            <h3 class="mt-1 text-3xl font-extrabold tracking-tight text-zinc-900">96%</h3>
            <span class="mt-2 inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">Pesanan siap diambil</span>
          </div>

          <div class="backdrop-blur-xl bg-white/40 border border-white/60 shadow-[0_0_20px_rgba(6,182,212,0.12)] rounded-2xl p-5 w-full max-w-md">
            <div class="flex items-center justify-between gap-3">
              <p class="text-sm font-semibold text-zinc-700">Infografik Proses</p>
              <span class="rounded-full bg-cyan-100 px-3 py-1 text-xs font-bold text-cyan-700">Order to Delivery</span>
            </div>

            <div class="mt-4 flex items-center justify-between gap-2 text-center">
              <div class="flex flex-1 flex-col items-center gap-2 rounded-2xl bg-white/70 px-2 py-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-zinc-900 text-lg text-white">🧾</div>
                <span class="text-[11px] font-semibold text-zinc-700">Order</span>
              </div>

              <span class="text-sm font-bold text-zinc-400">→</span>

              <div class="flex flex-1 flex-col items-center gap-2 rounded-2xl bg-cyan-100/80 px-2 py-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-cyan-500 text-lg text-white">🧺</div>
                <span class="text-[11px] font-semibold text-zinc-700">Washing</span>
              </div>

              <span class="text-sm font-bold text-zinc-400">→</span>

              <div class="flex flex-1 flex-col items-center gap-2 rounded-2xl bg-white/70 px-2 py-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-500 text-lg text-white">🌬️</div>
                <span class="text-[11px] font-semibold text-zinc-700">Dry</span>
              </div>

              <span class="text-sm font-bold text-zinc-400">→</span>

              <div class="flex flex-1 flex-col items-center gap-2 rounded-2xl bg-white/70 px-2 py-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-amber-500 text-lg text-white">🚚</div>
                <span class="text-[11px] font-semibold text-zinc-700">Deliver</span>
              </div>
            </div>
          </div>
        </div>
      </main>
    </section>

    <section class="bg-white/60 py-16" id="services">
      <div class="container mx-auto px-4">
        <div class="mb-8 max-w-2xl">
          <p class="mb-3 text-xs font-extrabold tracking-[0.28em] text-[#b45829]">Fitur utama</p>
          <h2 class="text-3xl font-extrabold tracking-tight text-zinc-900 sm:text-4xl">Layanan yang dirancang untuk bisnis laundry modern</h2>
          <p class="mt-3 text-zinc-600">Semua modul penting tersedia untuk mendukung efisiensi operasional, pelanggan, dan laporan keuangan.</p>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
          <article class="rounded-[26px] border border-zinc-200 bg-white p-6 shadow-[0_16px_40px_rgba(15,23,42,0.06)]">
            <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-zinc-900 text-white">📊</div>
            <h3 class="text-xl font-bold text-zinc-900">Dashboard Admin</h3>
            <p class="mt-2 text-zinc-600">Ringkasan total pelanggan, transaksi, pendapatan, status pesanan, dan grafik penjualan.</p>
          </article>
          <article class="rounded-[26px] border border-zinc-200 bg-white p-6 shadow-[0_16px_40px_rgba(15,23,42,0.06)]">
            <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500 text-white">📦</div>
            <h3 class="text-xl font-bold text-zinc-900">Order & Tracking</h3>
            <p class="mt-2 text-zinc-600">Pesanan bisa langsung ditambahkan, diperbarui statusnya, dan dilacak oleh pelanggan dari dashboard user.</p>
          </article>
          <article class="rounded-[26px] border border-zinc-200 bg-white p-6 shadow-[0_16px_40px_rgba(15,23,42,0.06)]">
            <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500 text-white">💳</div>
            <h3 class="text-xl font-bold text-zinc-900">Pembayaran Online</h3>
            <p class="mt-2 text-zinc-600">Integrasi Midtrans memudahkan pembayaran QRIS, transfer bank, e-wallet, dan virtual account.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="bg-[#f8f4ef] py-16" id="pricing">
      <div class="container mx-auto px-4">
        <div class="mb-8 max-w-2xl">
          <p class="mb-3 text-xs font-extrabold tracking-[0.28em] text-[#b45829]">Paket layanan</p>
          <h2 class="text-3xl font-extrabold tracking-tight text-zinc-900 sm:text-4xl">Pilih paket yang sesuai kebutuhan pelanggan</h2>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
          <article class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-[0_16px_40px_rgba(15,23,42,0.06)]">
            <h3 class="text-xl font-bold text-zinc-900">Reguler</h3>
            <p class="mt-3 text-4xl font-extrabold tracking-tight text-zinc-900">Rp 7.000<span class="text-base font-medium text-zinc-500">/kg</span></p>
            <ul class="mt-4 space-y-2 text-zinc-600">
              <li>• Cuci + setrika</li>
              <li>• Estimasi 24 jam</li>
              <li>• Notifikasi status</li>
            </ul>
            <a href="views/auth/login.php" class="mt-6 inline-flex w-full items-center justify-center rounded-full border border-zinc-900 px-4 py-3 text-sm font-semibold text-zinc-900">Pilih Paket</a>
          </article>
          <article class="rounded-[28px] border border-cyan-300 bg-[linear-gradient(180deg,rgba(9,34,38,0.98),rgba(15,53,57,0.96))] p-6 text-white shadow-[0_20px_50px_rgba(6,42,52,0.24)]">
            <h3 class="text-xl font-bold">Express</h3>
            <p class="mt-3 text-4xl font-extrabold tracking-tight">Rp 10.000<span class="text-base font-medium text-cyan-100">/kg</span></p>
            <ul class="mt-4 space-y-2 text-cyan-50">
              <li>• Proses 6–8 jam</li>
              <li>• Prioritas antrian</li>
              <li>• Gratis pengambilan</li>
            </ul>
            <a href="views/auth/login.php" class="mt-6 inline-flex w-full items-center justify-center rounded-full bg-white px-4 py-3 text-sm font-semibold text-zinc-900">Pilih Paket</a>
          </article>
          <article class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-[0_16px_40px_rgba(15,23,42,0.06)]">
            <h3 class="text-xl font-bold text-zinc-900">Premium</h3>
            <p class="mt-3 text-4xl font-extrabold tracking-tight text-zinc-900">Rp 14.000<span class="text-base font-medium text-zinc-500">/kg</span></p>
            <ul class="mt-4 space-y-2 text-zinc-600">
              <li>• Detergen premium</li>
              <li>• Dry cleaning</li>
              <li>• Invoice digital</li>
            </ul>
            <a href="views/auth/login.php" class="mt-6 inline-flex w-full items-center justify-center rounded-full border border-zinc-900 px-4 py-3 text-sm font-semibold text-zinc-900">Pilih Paket</a>
          </article>
        </div>
      </div>
    </section>

    <section class="bg-white py-16" id="tracking">
      <div class="container mx-auto grid gap-8 px-4 lg:grid-cols-[1fr_0.9fr] lg:items-center">
        <div>
          <p class="mb-3 text-xs font-extrabold tracking-[0.28em] text-[#b45829]">Tracking</p>
          <h2 class="text-3xl font-extrabold tracking-tight text-zinc-900 sm:text-4xl">Pelacakan pesanan yang jelas untuk pelanggan</h2>
          <p class="mt-3 max-w-xl text-zinc-600">Setiap tahap pekerjaan dicatat sehingga pelanggan bisa mengikuti proses laundry dari awal sampai selesai.</p>
        </div>
        <div class="rounded-[28px] border border-zinc-200 bg-[#f9fbfb] p-6 shadow-[0_16px_40px_rgba(15,23,42,0.06)]">
          <div class="grid gap-3">
            <div class="rounded-2xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-800">Order diterima</div>
            <div class="rounded-2xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-800">Sedang diproses</div>
            <div class="rounded-2xl bg-cyan-500 px-4 py-3 font-semibold text-white">Dicuci</div>
            <div class="rounded-2xl bg-zinc-100 px-4 py-3 font-semibold text-zinc-700">Disetrika</div>
            <div class="rounded-2xl bg-zinc-100 px-4 py-3 font-semibold text-zinc-700">Siap diambil</div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-[#f5f1eb] py-16" id="contact">
      <div class="container mx-auto px-4">
        <div class="rounded-[32px] border border-zinc-200 bg-white p-8 shadow-[0_20px_50px_rgba(15,23,42,0.07)] lg:flex lg:items-center lg:justify-between lg:gap-8">
          <div class="max-w-2xl">
            <p class="mb-3 text-xs font-extrabold tracking-[0.28em] text-[#b45829]">Hubungi kami</p>
            <h2 class="text-3xl font-extrabold tracking-tight text-zinc-900 sm:text-4xl">Siap memulai sistem laundry digital Anda?</h2>
            <p class="mt-3 text-zinc-600">Gunakan tampilan admin dan user yang sudah disiapkan sebagai fondasi awal proyek Anda.</p>
          </div>
          <a href="views/auth/login.php" class="mt-6 inline-flex items-center rounded-full bg-zinc-900 px-5 py-3 text-sm font-semibold text-white lg:mt-0">Buka Halaman Login</a>
        </div>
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
