# LaundryPro

Website laundry berbasis PHP native, MySQL, dan Midtrans.

## Cara Pakai Cepat
1. Pastikan XAMPP aktif dan Apache + MySQL berjalan.
2. Buka `http://127.0.0.1:8000/setup.php` jika menjalankan PHP built-in server, atau `http://localhost/laundry/setup.php` jika lewat XAMPP.
3. Klik `Jalankan Setup` untuk membuat database `laundry_db` dan data demo.
4. Buka `index.php` untuk masuk ke website.

## Akun Demo
- Admin: `admin@laundrypro.id` / `admin123`
- User: `user@laundrypro.id` / `user123`

## Halaman Penting
- `index.php`
- `views/auth/login.php`
- `views/admin/dashboard.php`
- `views/admin/orders.php`
- `views/user/dashboard.php`
- `views/user/order.php`
- `views/user/payment.php`
- `views/user/tracking.php`
- `views/user/profile.php`

## Catatan Midtrans
1. Copy file `.env.example` menjadi `.env`.
2. Isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY` sesuai akun Midtrans Anda.
3. Jika key belum diisi, halaman pembayaran akan memakai mode demo agar aplikasi tetap bisa dipakai.
