# Struktur Project Abid Konveksi

Project ini memakai CodeIgniter 3 dengan pola MVC. File tidak dipindahkan sembarangan karena controller, route, model, dan view CodeIgniter saling bergantung pada path.

## Alur Request

1. Request masuk lewat `index.php`.
2. Route dibaca dari `application/config/routes.php`.
3. Controller menerima request, validasi awal, dan menentukan view.
4. Model mengambil atau menyimpan data ke database.
5. View menampilkan halaman admin, customer, invoice, atau form.
6. Asset CSS/JS dari `assets/` mengatur tampilan dan interaksi.

## Controller

- `application/controllers/Auth.php`
  Mengatur login, register, Google login, logout, dan session user.
- `application/controllers/User.php`
  Mengatur portal customer: dashboard, katalog, order, profil, history, dan cetak struk.
- `application/controllers/admin/Dashboard.php`
  Mengatur ringkasan dashboard admin.
- `application/controllers/admin/Orders.php`
  Mengatur CRUD order admin, status order, upload desain, dan invoice.
- `application/controllers/admin/Notifications.php`
  Endpoint JSON untuk notifikasi order baru di topbar admin.
- `application/controllers/admin/Products.php`
  Mengatur CRUD produk dan relasi produk dengan master data.
- `application/controllers/admin/Customers.php`
  Mengatur CRUD customer.
- `application/controllers/admin/Jenis_kain.php`
  Mengatur master data jenis kain dan relasi warna.
- `application/controllers/admin/Warna.php`
  Mengatur master data warna.
- `application/controllers/admin/Varian_baju.php`
  Mengatur master data varian baju.
- `application/controllers/admin/Kombinasi_warna.php`
  Mengatur master data kombinasi warna.
- `application/controllers/admin/Media_cetak.php`
  Mengatur master data media cetak.

## Model

- `application/models/Auth_model.php`
  Query untuk login, register, cek username/email, dan integrasi Google.
- `application/models/konveksi_model.php`
  Model umum/legacy untuk data produk, customer, order, katalog, dan dashboard.
- `application/models/admin/Order_model.php`
  Query order admin, invoice, dashboard order, grafik, dan rekomendasi produksi.
- `application/models/admin/Product_model.php`
  Query produk dan sinkronisasi relasi produk.
- `application/models/admin/Customer_model.php`
  Query customer berbasis tabel `users`.
- `application/models/admin/Reference_model.php`
  Query master data seperti jenis kain, warna, varian, kombinasi warna, dan media cetak.
- `application/models/admin/Master_model.php`
  Helper CRUD sederhana untuk tabel master.

## View

- `application/views/vlogin.php`
  Halaman login.
- `application/views/vregister.php`
  Halaman register.
- `application/views/errors/`
  Halaman error bawaan CodeIgniter.
- `application/views/admin/template/`
  Layout admin: head, navbar, sidebar, content, footer.
- `application/views/admin/orders/`
  Tampilan daftar, tambah, dan edit order admin.
- `application/views/admin/produk/`
  Tampilan daftar, tambah, dan edit produk.
- `application/views/admin/customer/`
  Tampilan daftar, tambah, dan edit customer.
- `application/views/admin/*/`
  Tampilan master data admin.
- `application/views/customer/layout/`
  Layout customer: head, header, sidebar, footer.
- `application/views/customer/pages/`
  Halaman customer: dashboard, katalog, order, profile, history.
- `application/views/customer/partials/receipt_preview.php`
  Partial preview struk modal yang dipakai customer dan admin.
- `application/views/shared/invoice_receipt.php`
  Template invoice/struk satu halaman untuk cetak langsung.

Struktur view lama di root seperti `views/produk`, `views/orders`, `views/warna`, `views/template`, dan folder master data lain sudah dibersihkan karena duplikat dengan `views/admin/...` dan tidak dipanggil controller aktif.

## Asset

- `assets/css/admin/styles.css`
  CSS utama bawaan/admin.
- `assets/css/admin/modules/`
  CSS modular admin: theme, layout, dashboard, table, notification, responsive.
- `assets/css/customer/portal.css`
  Entry CSS portal customer.
- `assets/css/customer/modules/`
  CSS modular customer: layout, component, katalog, order, profile, receipt, responsive.
- `assets/js/admin/scripts.js`
  JavaScript admin untuk sidebar mobile dan interaksi layout.
- `assets/js/admin/order-notifications.js`
  JavaScript polling realtime untuk notifikasi order baru.
- `assets/js/admin/datatables-simple-demo.js`
  JavaScript DataTables admin.
- `assets/img/brand/`
  Logo dan aset brand.
- `assets/templates/sb-admin/`
  Arsip contoh HTML bawaan SB Admin. Tidak dipakai langsung oleh aplikasi.
- `assets/uploads/`
  File upload produk dan desain order. Jangan dipindahkan tanpa update konfigurasi upload.

## Pola Penamaan

- Controller admin memakai nama fitur: `Orders`, `Products`, `Customers`.
- View admin memakai prefix `v`, contoh `vorders.php`, `vtambah_orders.php`, `veditorders.php`.
- CSS yang bersifat global modul diletakkan di `assets/css/*/modules/responsive.css`.
- View yang dipakai bersama diletakkan di `application/views/shared/`.
- Partial kecil yang dipakai ulang diletakkan di folder `partials/`.

## Catatan Maintenance

- Tambah menu admin: buat controller di `application/controllers/admin/`, model di `application/models/admin/`, view di `application/views/admin/`, lalu update sidebar dan route.
- Tambah halaman customer: tambahkan method di `User.php`, buat view di `customer/pages/`, dan pastikan layout customer memuat CSS/JS yang dibutuhkan.
- Tambah field order: update form tambah/edit admin, form customer, validasi controller, query model, dan template struk.
- Untuk asset, selalu pakai `base_url('assets/...')`.
- Untuk link internal, selalu pakai `site_url('route/...')`.
- Untuk output dari database, gunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` di view.
