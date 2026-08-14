# Catatan Perubahan Project Abid Konveksi

Dokumen ini merangkum pekerjaan yang dilakukan pada project Abid Konveksi dari awal sampai kondisi workspace saat ini.

## Gambaran Umum

Project tetap memakai CodeIgniter 3, tetapi struktur dan fitur aplikasi sudah diperapikan menjadi dua area besar:

- Area customer untuk katalog, order, profil, riwayat, dan cetak struk.
- Area admin untuk dashboard, produk, customer, order, master data, invoice, dan notifikasi.

Selain penambahan fitur, project juga dibersihkan dari file contoh/template bawaan yang tidak dipakai langsung oleh aplikasi.

## Perubahan Struktur Project

- Membuat dokumentasi struktur project di `PROJECT_STRUCTURE.md`.
- Merapikan pola MVC:
  - Controller admin diletakkan di `application/controllers/admin/`.
  - Model admin diletakkan di `application/models/admin/`.
  - View admin diletakkan di `application/views/admin/`.
  - View customer baru diletakkan di `application/views/customer/`.
  - Template invoice/struk bersama diletakkan di `application/views/shared/`.
- Menghapus struktur customer portal lama di `application/views/customer_portal/` karena diganti dengan struktur baru `application/views/customer/`.
- Mengarsipkan/memindahkan asset template SB Admin ke struktur asset yang lebih jelas.

## Routing

- Mengubah default controller menjadi `User`, sehingga halaman utama diarahkan ke portal/customer front.
- Menambahkan route alias `dashboard_abidkonveksi/...` untuk mengarah ke controller admin baru.
- Menambahkan route customer:
  - Dashboard customer.
  - Katalog produk.
  - Form order.
  - Submit order.
  - Mulai order dari produk tertentu.
  - Profil customer.
  - Update profil.
  - Riwayat order.
  - Cetak order/struk.
- Menambahkan route admin untuk:
  - Dashboard.
  - Produk.
  - Customer.
  - Orders.
  - Jenis kain.
  - Warna.
  - Varian baju.
  - Kombinasi warna.
  - Media cetak.
  - Notifikasi order.

## Login, Register, dan Auth

- Mengembangkan `Auth.php` untuk login manual, register, logout, dan login Google.
- Menambahkan integrasi Google OAuth melalui konfigurasi `application/config/google.php`.
- Menambahkan dependency `google/apiclient` di `composer.json`.
- Mengembangkan `Auth_model.php` untuk:
  - Validasi login manual.
  - Cek username/email.
  - Register user.
  - Mencari user berdasarkan Google ID atau email.
  - Sinkronisasi profil Google ke user.
  - Membuat user customer dari akun Google.
- Memperbarui halaman login agar mendukung tombol login Google.
- Menyederhanakan halaman register agar lebih sesuai dengan alur customer.
- Menambahkan validasi redirect agar login dapat kembali ke halaman tujuan dengan lebih aman.

Catatan keamanan: konfigurasi Google OAuth sudah ada, tetapi credential sebaiknya tidak dipublikasi ke repository publik. Idealnya dipindahkan ke environment/config lokal saat production.

## Base Controller dan Akses Admin

- Mengembangkan `application/core/MY_Controller.php`.
- Menambahkan pola controller admin berbasis `MY_Admin_Controller`.
- Controller admin sekarang lebih konsisten dalam pengecekan session/akses admin.
- Dashboard admin dan fitur admin diarahkan lewat controller modular, bukan controller lama yang terlalu besar.

## Portal Customer

- Mengembangkan ulang `User.php` sebagai controller utama customer.
- Menambahkan halaman customer:
  - Dashboard.
  - Katalog produk.
  - Form order.
  - Profil.
  - Riwayat order.
- Menambahkan layout customer:
  - Head.
  - Header.
  - Sidebar/navigasi.
  - Footer.
- Menambahkan form profil customer.
- Menambahkan validasi agar customer melengkapi nama, alamat, dan nomor WhatsApp sebelum order.
- Akun Google mendapat perlakuan khusus:
  - Email berasal dari Google.
  - Nama awal bisa diambil dari Google.
  - Data profil tetap bisa dilengkapi untuk kebutuhan invoice/order.

## Order Customer

- Customer bisa memilih produk dari katalog lalu masuk ke form order.
- Form order mendukung:
  - Produk.
  - Jenis kain.
  - Warna.
  - Varian baju.
  - Kombinasi warna.
  - Media cetak.
  - Input jumlah berdasarkan ukuran.
  - Upload gambar/desain order.
- Menambahkan validasi referensi order agar pilihan warna, kain, varian, kombinasi warna, dan media cetak sesuai data yang ada.
- Menambahkan filter otomatis di form:
  - Pilihan warna menyesuaikan jenis kain.
  - Kombinasi warna dan media cetak menyesuaikan produk.
  - Total jumlah dihitung dari input ukuran.
- Menambahkan nomor transaksi otomatis untuk order.
- Menambahkan link konsultasi WhatsApp setelah order dikirim.
- Menambahkan cetak order/struk untuk customer.

## Admin Dashboard

- Mengembangkan dashboard admin agar menampilkan ringkasan order dan data penting.
- Menambahkan query dashboard pada `Order_model.php`, seperti:
  - Ringkasan jumlah order.
  - Ringkasan status.
  - Data grafik/tren.
  - Rekomendasi produksi.
- Memperbarui tampilan dashboard admin di template content.
- Menambahkan styling dashboard modular di `assets/css/admin/modules/dashboard.css`.

## Manajemen Order Admin

- Mengembangkan `application/controllers/admin/Orders.php`.
- Mengembangkan `application/models/admin/Order_model.php`.
- Memperbarui view:
  - `vorders.php`
  - `vtambah_orders.php`
  - `veditorders.php`
- Admin bisa membuat, melihat, mengedit, menghapus, dan mencetak order.
- Admin bisa upload gambar/desain pada order.
- Menambahkan field order yang lebih lengkap:
  - Customer.
  - Produk.
  - Jenis kain.
  - Warna.
  - Varian baju.
  - Kombinasi warna.
  - Media cetak.
  - Ukuran/jumlah.
  - Status.
  - Gambar desain.
- Menambahkan update status order lewat tampilan daftar order.
- Mengganti file cetak order lama dengan template shared invoice/receipt yang bisa dipakai bersama.

## Invoice dan Struk

- Menambahkan template bersama `application/views/shared/invoice_receipt.php`.
- Menambahkan partial preview struk untuk customer/admin.
- Cetak order customer dan admin memakai data invoice yang lebih lengkap.
- Struk menampilkan detail seperti produk, customer, ukuran, varian, warna, kain, kombinasi warna, media cetak, dan informasi pembayaran.

## Notifikasi Order Admin

- Menambahkan controller `application/controllers/admin/Notifications.php`.
- Menambahkan endpoint JSON untuk notifikasi order baru.
- Menambahkan UI notifikasi di navbar admin.
- Menambahkan JavaScript polling notifikasi di `assets/js/admin/order-notifications.js`.
- Menambahkan CSS notifikasi di module admin.
- Admin dapat melihat jumlah order baru dan menandai notifikasi sebagai dibaca.

## Manajemen Produk

- Mengembangkan `application/controllers/admin/Products.php`.
- Mengembangkan `application/models/admin/Product_model.php`.
- Memperbarui view:
  - `vproduk.php`
  - `vtambah_produk.php`
  - `veditproduk.php`
- Produk sekarang bisa dikaitkan dengan master data:
  - Jenis kain.
  - Warna.
  - Varian baju.
  - Kombinasi warna.
  - Media cetak.
- Menambahkan sinkronisasi relasi produk ke tabel relasi produk.
- Menambahkan dukungan upload gambar produk.
- Memperbaiki tampilan dan data produk agar lebih sesuai untuk katalog customer.

## Manajemen Customer Admin

- Mengembangkan `application/models/admin/Customer_model.php`.
- Memperbarui tampilan customer:
  - `vcustomer.php`
  - `veditcustomer.php`
- Data customer diarahkan ke tabel user/customer yang lebih konsisten.
- Admin bisa melihat dan mengelola data customer yang dipakai untuk order.

## Master Data

- Mengembangkan `application/models/admin/Reference_model.php`.
- Memperbarui controller dan view master data:
  - Jenis kain.
  - Warna.
  - Varian baju.
  - Kombinasi warna.
  - Media cetak.
- Menambahkan controller baru `application/controllers/admin/Kombinasi_warna.php`.
- Menambahkan view baru untuk kombinasi warna di `application/views/admin/kombinasi_warna/`.
- Jenis kain sekarang dapat direlasikan dengan warna.
- Media cetak memiliki field harga opsional.
- Beberapa view master data dibersihkan dari dependency/field lama yang tidak lagi dipakai.

## Model Legacy / Umum

- Mengembangkan `application/models/konveksi_model.php`.
- Model ini masih dipakai untuk kebutuhan umum/customer, seperti:
  - Produk katalog.
  - Order customer.
  - Invoice.
  - Riwayat order.
  - Data referensi untuk form customer.
- Query dibuat lebih lengkap agar dapat mengambil relasi produk, kain, warna, varian, kombinasi warna, dan media cetak.

## Tampilan Admin

- Memperbarui template admin:
  - `head.php`
  - `navbar.php`
  - `sidebar.php`
  - `content.php`
  - `footer.php`
- Menambahkan navigasi sidebar untuk fitur baru.
- Menambahkan active state menu.
- Menambahkan styling modular admin:
  - Theme.
  - Layout.
  - Dashboard.
  - Table.
  - Notification.
  - Responsive.
- Menambahkan script admin untuk sidebar/mobile layout dan notifikasi.

## Tampilan Customer

- Mengganti CSS customer lama dengan struktur baru di `assets/css/customer/`.
- Menambahkan module CSS customer:
  - Layout.
  - Components.
  - Katalog.
  - Order.
  - Profile.
  - Receipt.
  - Responsive.
- Membuat tampilan customer lebih lengkap untuk pengalaman belanja/order:
  - Katalog produk.
  - Form order bertahap.
  - Preview desain/upload.
  - Info profil.
  - Riwayat order.
  - Preview/cetak struk.

## Upload dan Asset

- Menambahkan konfigurasi MIME upload di `application/config/mimes.php`.
- Upload produk dan desain order diarahkan ke `assets/uploads/`.
- Menambahkan beberapa asset upload baru untuk produk/order.
- Menghapus satu file upload lama yang sudah tidak dipakai.
- Menambahkan asset brand di `assets/img/`.
- Membersihkan file HTML contoh bawaan template seperti `index.html`, `login.html`, `register.html`, `tables.html`, dan halaman error statis di folder `assets/`.

## Dependency / Upgrade

- Menambahkan package `google/apiclient` untuk login Google.
- Mempertahankan CodeIgniter 3 sebagai framework utama.
- Struktur frontend dipisahkan lebih modular agar lebih mudah dirawat.
- Beberapa halaman lama diganti dengan view baru yang lebih sesuai dengan alur admin/customer.

## File Baru Penting

- `PROJECT_STRUCTURE.md`
- `CATATAN_PERUBAHAN.md`
- `application/config/google.php`
- `application/config/mimes.php`
- `application/controllers/admin/Kombinasi_warna.php`
- `application/controllers/admin/Notifications.php`
- `application/views/customer/`
- `application/views/shared/invoice_receipt.php`
- `assets/css/admin/`
- `assets/css/customer/`
- `assets/img/`
- `assets/js/admin/order-notifications.js`
- `assets/templates/`

## File/Folder yang Dibersihkan

- `application/views/customer_portal/`
- File cetak order lama `application/views/admin/orders/vcetak_orders.php`
- File HTML contoh bawaan di `assets/`, seperti:
  - `index.html`
  - `login.html`
  - `register.html`
  - `password.html`
  - `tables.html`
  - `charts.html`
  - `layout-static.html`
  - `layout-sidenav-light.html`
  - `401.html`
  - `404.html`
  - `500.html`

## Kondisi Akhir

Pada kondisi saat ini, project sudah berkembang dari aplikasi CRUD sederhana menjadi aplikasi konveksi dengan:

- Portal customer.
- Katalog produk.
- Login manual dan Google.
- Profil customer.
- Order online dengan upload desain.
- Riwayat dan cetak struk.
- Dashboard admin.
- CRUD produk, customer, order, dan master data.
- Relasi produk dengan atribut produksi.
- Notifikasi order baru.
- Struktur asset dan view yang lebih rapi.

## Catatan Lanjutan

Hal yang sebaiknya dicek sebelum production:

- Pastikan struktur database sudah sesuai dengan field dan tabel relasi baru.
- Pindahkan Google OAuth credential ke konfigurasi lokal/environment.
- Pastikan folder `assets/uploads/` writable di server.
- Jalankan pengecekan PHP lint pada controller, model, dan view yang berubah.
- Uji alur lengkap:
  - Register/login manual.
  - Login Google.
  - Update profil customer.
  - Order dari katalog.
  - Upload desain.
  - Admin update status order.
  - Cetak struk customer/admin.
  - Notifikasi order baru di navbar admin.
