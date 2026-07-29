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
          <a href="#tracking" class="transition hover:text-orange-700">Pelacakan</a>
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
            <p class="text-sm text-cyan-100/80">Hemat </p>
            <h3 class="mt-1 text-3xl font-extrabold tracking-tight">Rp 7000</h3>
            <span class="mt-2 inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-cyan-100">Hemat Bersama LaundryPro</span>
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
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
          <article class="relative overflow-hidden rounded-[28px] border border-zinc-200 bg-white p-6 shadow-[0_20px_40px_rgba(15,23,42,0.08)] transition hover:-translate-y-1">
            <div class="absolute right-6 top-6 hidden md:block">
              <img src="images/4.png" alt="Dashboard illustration" class="h-20 w-20 object-contain opacity-90" />
            </div>
            <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-[32px] bg-slate-900 text-white shadow-lg">
              <img src="images/4.png" alt="Icon Dashboard Admin" class="h-12 w-12 object-contain" />
            </div>
            <h3 class="text-xl font-bold text-zinc-900">Dashboard Admin</h3>
            <p class="mt-3 text-sm leading-6 text-zinc-600">Ringkasan total pelanggan, transaksi, pendapatan, status pesanan, dan grafik penjualan.</p>
          </article>

          <article class="relative overflow-hidden rounded-[28px] border border-zinc-200 bg-white p-6 shadow-[0_20px_40px_rgba(15,23,42,0.08)] transition hover:-translate-y-1">
            <div class="absolute right-6 top-6 hidden md:block">
              <img src="images/5.png" alt="Order illustration" class="h-20 w-20 object-contain opacity-90" />
            </div>
            <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-[32px] bg-cyan-500 text-white shadow-lg">
              <img src="images/5.png" alt="Icon Order & Tracking" class="h-12 w-12 object-contain" />
            </div>
            <h3 class="text-xl font-bold text-zinc-900">Order & Tracking</h3>
            <p class="mt-3 text-sm leading-6 text-zinc-600">Pesanan bisa langsung ditambahkan, diperbarui statusnya, dan dilacak oleh pelanggan dari dashboard user.</p>
          </article>

          <article class="relative overflow-hidden rounded-[28px] border border-zinc-200 bg-white p-6 shadow-[0_20px_40px_rgba(15,23,42,0.08)] transition hover:-translate-y-1">
            <div class="absolute right-6 top-6 hidden md:block">
              <img src="images/6.png" alt="Payment illustration" class="h-20 w-20 object-contain opacity-90" />
            </div>
            <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-[32px] bg-emerald-500 text-white shadow-lg">
              <img src="images/6.png" alt="Icon Pembayaran Online" class="h-12 w-12 object-contain" />
            </div>
            <h3 class="text-xl font-bold text-zinc-900">Pembayaran Online</h3>
            <p class="mt-3 text-sm leading-6 text-zinc-600">Integrasi Midtrans memudahkan pembayaran QRIS, transfer bank, e-wallet, dan virtual account.</p>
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
              <li>• Cuci + Lipat</li>
              <li>• Estimasi 3 Hari</li>
              <li>• Deterjen & pewangi standar</li>
              <li>• Notifikasi status</li>
            </ul>
            <a href="views/auth/login.php" class="mt-6 inline-flex w-full items-center justify-center rounded-full border border-zinc-900 px-4 py-3 text-sm font-semibold text-zinc-900">Pilih Paket</a>
          </article>
          <article class="rounded-[28px] border border-cyan-300 bg-[linear-gradient(180deg,rgba(9,34,38,0.98),rgba(15,53,57,0.96))] p-6 text-white shadow-[0_20px_50px_rgba(6,42,52,0.24)]">
            <h3 class="text-xl font-bold">Express</h3>
            <p class="mt-3 text-4xl font-extrabold tracking-tight">Rp 10.000<span class="text-base font-medium text-cyan-100">/kg</span></p>
            <ul class="mt-4 space-y-2 text-cyan-50">
              <li>• Cuci + Lipat + Setrika</li>
              <li>• Estimasi 2 Hari</li>
              <li>• Deterjen premium</li>
              <li>• Prioritas antrean</li>
              <li>• Notifikasi status</li>
            </ul>
            <a href="views/auth/login.php" class="mt-6 inline-flex w-full items-center justify-center rounded-full bg-white px-4 py-3 text-sm font-semibold text-zinc-900">Pilih Paket</a>
          </article>
          <article class="rounded-[28px] border border-zinc-200 bg-white p-6 shadow-[0_16px_40px_rgba(15,23,42,0.06)]">
            <h3 class="text-xl font-bold text-zinc-900">Premium</h3>
            <p class="mt-3 text-4xl font-extrabold tracking-tight text-zinc-900">Rp 18.000<span class="text-base font-medium text-zinc-500">/kg</span></p>
            <ul class="mt-4 space-y-2 text-zinc-600">
              <li>• Cuci + Lipat + Setrika</li>
              <li>• Deterjen & pewangi premium</li>
              <li>•Gratis pengambilan & pengantaran</li>
              <li>• Selesai dalam 5-6 Jam</li>
              <li>• Notifikasi status</li>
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
        <div class="relative overflow-hidden rounded-[32px] border border-zinc-200 bg-white p-8 shadow-[0_20px_50px_rgba(15,23,42,0.07)] lg:flex lg:items-center lg:justify-between lg:gap-8">
          <div class="max-w-2xl">
            <p class="mb-3 text-xs font-extrabold tracking-[0.28em] text-[#b45829]">Hubungi kami</p>
            <h2 class="text-3xl font-extrabold tracking-tight text-zinc-900 sm:text-4xl">Siap memulai sistem laundry digital Anda?</h2>
            <p class="mt-3 text-zinc-600">Gunakan tampilan admin dan user yang sudah disiapkan sebagai fondasi awal proyek Anda.</p>
          </div>
          <div class="mt-6 flex items-center justify-end gap-4 lg:mt-0 lg:w-auto">
            <a href="views/auth/login.php" class="inline-flex items-center rounded-full bg-zinc-900 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-slate-900/20 transition hover:-translate-y-0.5">Buka Halaman Login</a>
            <img src="images/7.png" alt="Laundry illustration" class="hidden h-24 w-30 object-contain md:block" />
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="bg-slate-950 text-slate-200">
    <div class="container mx-auto px-4 py-16">
      <div class="relative overflow-hidden rounded-[32px] bg-slate-900/90 p-10 shadow-[0_25px_80px_rgba(15,23,42,0.35)]">
        <div class="grid gap-10 md:grid-cols-3">
          <div class="space-y-4">
            <h3 class="text-xl font-bold text-white">LaundryPro</h3>
            <p class="max-w-sm text-slate-300">LaundryPro – Solusi laundry terpercaya dengan hasil bersih maksimal, wangi tahan lama, dan pelayanan cepat setiap hari.</p>
          </div>

          <div>
            <h4 class="mb-4 text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Menu</h4>
            <ul class="space-y-3 text-slate-300">
              <li><a href="#services" class="transition hover:text-white">Beranda</a></li>
              <li><a href="#services" class="transition hover:text-white">Layanan</a></li>
              <li><a href="#pricing" class="transition hover:text-white">Paket</a></li>
              <li><a href="#pricing" class="transition hover:text-white">Traking</a></li>
              <li><a href="#pricing" class="transition hover:text-white">Kontak</a></li>
            </ul>
          </div>

          <div>
            <h4 class="mb-4 text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Kontak</h4>
            <ul class="space-y-4 text-slate-300">
              <li class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-800 text-slate-200">📞</span>
                <span>082-341-658-576</span>
              </li>
              <li class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-800 text-slate-200">✉️</span>
                <span>support@laundrypro.id</span>
              </li>
              <li class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-800 text-slate-200">📍</span>
                <span>Jln. lintas malaju, kec. kilo kab. Dompu</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="mt-10 border-t border-slate-800 pt-6 text-sm text-slate-500">© 2026 LaundryPro. Semua hak dilindungi.</div>
    </div>
  </footer>

  <script src="assets/js/app.js"></script>
</body>
</html>
