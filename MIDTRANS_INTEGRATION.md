# Integrasi Midtrans DP 50% dan Pelunasan

Dokumen ini menjelaskan implementasi pembayaran dua tahap pada project Abid Konveksi. Aplikasi menggunakan Midtrans Snap yang sama untuk Sandbox dan Production; perbedaannya hanya berasal dari environment server.

## Prinsip keamanan

- Server Key hanya dibaca backend dari environment variable.
- Client Key boleh dikirim ke browser karena memang digunakan oleh Snap.js.
- Callback JavaScript tidak pernah menandai pembayaran sebagai lunas.
- Perubahan status pembayaran hanya dilakukan oleh webhook yang signature dan nominalnya valid.
- Harga katalog dikunci saat order masuk `Menunggu DP`; harga custom dikunci setelah admin menyelesaikan konfirmasi.
- Order yang sudah memiliki transaksi pembayaran tidak bisa dihapus atau dibatalkan langsung agar audit pembayaran tidak hilang.

## Environment variable

Jangan menaruh nilai key di repository. Tambahkan variabel berikut pada environment Windows/server, kemudian restart Apache atau Laragon.

### Sandbox

```text
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SERVER_KEY=isi-server-key-sandbox
MIDTRANS_CLIENT_KEY=isi-client-key-sandbox
MIDTRANS_NOTIFICATION_URL=https://alamat-publik/index.php/payment/midtrans/notification
```

Key Sandbox memiliki awalan `SB-Mid-`. Localhost tidak dapat menerima webhook dari Midtrans; gunakan alamat HTTPS publik/tunnel selama pengujian.

### Production

```text
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_SERVER_KEY=isi-server-key-production-baru
MIDTRANS_CLIENT_KEY=isi-client-key-production-baru
MIDTRANS_NOTIFICATION_URL=https://domain-production/index.php/payment/midtrans/notification
```

`MIDTRANS_IS_PRODUCTION` otomatis memilih endpoint SDK dan URL Snap.js yang benar. Tidak perlu mengubah source code ketika go-live.

## Alur bisnis

1. Customer membuat order; backend menghitung ulang seluruh harga dari database.
2. Order katalog masuk `Menunggu DP`; permintaan variasi di luar katalog masuk `Menunggu Konfirmasi`.
3. Halaman hasil order otomatis membuka Snap untuk DP sebesar `intdiv(total_harga, 2)`.
4. Customer dapat menutup Snap dan memilih bayar nanti dari Riwayat.
5. Webhook `capture/settlement` yang valid mengubah pembayaran menjadi `dp_paid` dan order menjadi `Proses`.
6. Setelah produksi selesai, admin memilih `Pelunasan`.
7. Customer membayar `total_harga - nominal_dp` sebagai pelunasan.
8. Webhook atau sinkronisasi server yang sukses mengubah pembayaran menjadi `paid` dan order menjadi `Selesai`.

## Pemetaan notifikasi

| Status Midtrans | Efek aplikasi |
| --- | --- |
| `pending` | `dp_pending` atau `final_pending` |
| `capture` dengan fraud diterima | Pembayaran sukses |
| `settlement` | Pembayaran sukses |
| `challenge` | Tetap menunggu verifikasi |
| `deny`, `cancel`, `expire`, `failure` | Percobaan gagal; customer boleh membuat percobaan baru |

Notifikasi yang sama aman dikirim ulang. Notifikasi terlambat tidak dapat menurunkan transaksi yang sudah sukses.

## Endpoint

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| POST | `/index.php/customer/payment/dp/{id}` | Membuat/mengambil Snap Token DP milik customer |
| POST | `/index.php/customer/payment/pelunasan/{id}` | Membuat/mengambil Snap Token pelunasan |
| POST | `/index.php/customer/payment/sinkronisasi/{id}` | Memeriksa status transaksi langsung ke Midtrans |
| POST | `/index.php/payment/midtrans/notification` | Webhook publik Midtrans |

Project saat ini masih memakai `index.php` pada URL CodeIgniter. Jika rewrite Apache kelak diaktifkan, bagian tersebut dapat dihilangkan dari URL publik.

## Metode pembayaran

Virtual Account bank, QRIS, dan metode lain diatur melalui Dashboard Midtrans. Implementasi tidak membatasi `enabled_payments`, sehingga Snap menampilkan metode yang aktif untuk merchant/environment tersebut.

## Estimasi harga live

Form order menampilkan harga produk, kain, media cetak, varian, kombinasi warna, harga satuan, jumlah, total, DP, dan pelunasan tanpa reload. Nilai ini berasal dari master harga yang dirender server sebagai atribut opsi dan hanya digunakan untuk tampilan.

Backend tetap mengambil ulang seluruh harga dari database melalui `submit_order`. Browser tidak mengirim atau menentukan nominal transaksi.

```text
harga_satuan = produk + kain + media + varian + kombinasi
total_harga = harga_satuan × total_qty
dp = intdiv(total_harga, 2)
pelunasan = total_harga - dp
```

## Bayar sekarang dan bayar nanti

Setelah order tersimpan, customer kembali ke `customer/order?created={id}`. ID tersebut diverifikasi terhadap customer yang login dan Snap DP dibuka otomatis satu kali.

- Harga customer dihitung ulang backend dan langsung dikunci saat submit.
- `Bayar Sekarang` aktif ketika status order `Menunggu DP`.
- Order lama yang masih `Menunggu Konfirmasi` tetap memerlukan tindakan admin.
- `Bayar Nanti` tidak membuat Snap Token dan mengarahkan customer ke Riwayat.
- Snap Token tetap dibuat oleh endpoint Payment yang sama; callback browser tidak mengubah status pembayaran.

## Riwayat, pembayaran, dan konsultasi

Setiap kartu riwayat menampilkan total, DP, nominal aktual yang sudah diterima dari transaksi sukses `order_payments`, sisa tagihan, serta badge pembayaran berbahasa Indonesia.

Urutan tindakan adalah:

```text
[Bayar/Lanjutkan Pembayaran] [Konsultasi WhatsApp] [Preview Struk]
```

Kondisi tombol pembayaran:

| Kondisi | Tampilan |
| --- | --- |
| `Menunggu Konfirmasi` | Menunggu Konfirmasi Admin (nonaktif) |
| `unpaid` dan harga terkunci | Bayar DP 50% |
| `dp_pending` | Lanjutkan Pembayaran DP |
| `dp_paid`, masih produksi | DP Lunas — pesanan sedang diproduksi |
| `Pelunasan` + `dp_paid` | Bayar Pelunasan |
| `final_pending` | Lanjutkan Pelunasan |
| `paid` | Badge Lunas |
| `Batal/cancelled` | Pembayaran tidak tersedia |

Konsultasi WhatsApp tidak lagi muncul langsung setelah submit. Tombolnya berada di Riwayat dan pesannya dibangun dari data order di database, termasuk status order dan pembayaran.

## Pengujian Sandbox

1. Pilih environment Sandbox pada Dashboard Midtrans dan ambil key Sandbox.
2. Pasang empat environment variable Sandbox lalu restart Laragon.
3. Pastikan URL webhook memakai HTTPS publik.
4. Buat order customer.
5. Admin mengubah status menjadi `Menunggu DP` setelah harga custom disepakati.
6. Customer membuka History dan memilih `Bayar DP 50%`.
7. Selesaikan pembayaran melalui simulator Sandbox.
8. Pastikan `order_payments`, `payment_notification_logs`, dan status order berubah.
9. Admin memilih `Pelunasan`, lalu customer menyelesaikan sisa pembayaran.
10. Uji notifikasi duplikat, transaksi kedaluwarsa, customer lain, dan nominal webhook yang tidak sesuai.

## File implementasi

- `application/config/midtrans.php`: konfigurasi environment.
- `application/libraries/Midtrans_service.php`: pembungkus SDK dan validasi signature.
- `application/models/Payment_model.php`: transaksi dan log webhook.
- `application/controllers/Payment.php`: pembuatan Snap Token dan webhook.
- `application/config/routes.php`: route pembayaran.
- `application/controllers/User.php`: validasi order baru, konfigurasi publik, dan pesan WhatsApp.
- `application/models/konveksi_model.php`: nominal terbayar aktual dari transaksi sukses.
- `application/views/customer/pages/order.php`: kalkulasi live dan pilihan bayar setelah submit.
- `application/views/customer/pages/history.php`: status, tagihan, tombol pembayaran, WhatsApp, dan struk.
- `application/views/customer/pages/dashboard.php`: penjelasan alur order terbaru.
- `application/views/customer/partials/midtrans_payment_script.php`: Snap UI bersama untuk Order dan Riwayat.
- `assets/css/customer/modules/order.css`: tampilan live price dan pembayaran responsif.
- `application/controllers/admin/Orders.php`: penguncian harga dan aturan status.
- `application/models/admin/Order_model.php`: ringkasan pembayaran admin.
- `application/views/admin/orders/vorders.php`: status pembayaran dan kontrol tahap order.
- File dashboard/report terkait diperbarui agar `Pelunasan` dihitung sebagai order aktif.

## Catatan sebelum Production

- Rotasi Server Key Production yang pernah terlihat pada screenshot.
- Gunakan HTTPS valid dan database user khusus, bukan `root` tanpa password.
- Aktifkan CSRF untuk form aplikasi setelah semua alur lama diuji. Route webhook sudah dikecualikan karena memakai signature Midtrans.
- Migrasikan password MD5 project ke `password_hash()` dan `password_verify()`.
- Rekonsiliasi order lama yang sudah `Proses` tetapi masih `payment_status=unpaid`.
- Uji refund dan susun SOP sebelum admin boleh membatalkan order yang sudah menerima pembayaran.
