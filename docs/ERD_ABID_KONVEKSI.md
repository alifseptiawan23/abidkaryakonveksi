# ERD Database Abid Konveksi

ERD ini dibuat dari skema aktual database `abid_konveksi`.

```mermaid
erDiagram
    USERS {
        int id PK
        varchar username UK
        varchar password
        enum role
        varchar nama_lengkap
        varchar alamat
        varchar no_wa
        varchar google_id UK
        varchar email UK
    }

    ORDERS {
        int id PK
        varchar no_transaksi UK
        date tanggal
        int id_customer FK
        enum status
        boolean requires_confirmation
        enum payment_status
        datetime price_locked_at
        datetime payment_completed_at
        int total_qty
        decimal total_harga
        text catatan_order
    }

    ORDER_DETAILS {
        int id_detail PK
        int id_order FK
        int id_produk FK
        int id_jenis_kain FK
        int id_warna FK
        int id_varian FK
        int id_kombinasi_warna FK
        int id_media_cetak FK
        int jumlah
        int size_s
        int size_m
        int size_l
        int size_xl
        int size_2xl
        int size_3xl
        int size_4xl
        int size_5xl
        varchar gambar
        decimal harga_produk
        decimal harga_jenis_kain
        decimal harga_media_cetak
        decimal harga_varian
        decimal harga_kombinasi_warna
        decimal harga_lain_lain
        varchar keterangan_lain_lain
        decimal harga_satuan
        decimal subtotal
    }

    ORDER_PAYMENTS {
        bigint id PK
        int id_order FK
        enum payment_stage
        int attempt_number
        varchar midtrans_order_id UK
        varchar idempotency_key UK
        varchar transaction_id UK
        bigint gross_amount
        char currency
        varchar snap_token
        varchar payment_type
        varchar transaction_status
        varchar fraud_status
        datetime settlement_time
        datetime expiry_time
        datetime paid_at
    }

    PAYMENT_NOTIFICATION_LOGS {
        bigint id PK
        bigint id_payment FK
        varchar midtrans_order_id
        varchar transaction_id
        char event_hash UK
        varchar transaction_status
        boolean is_signature_valid
        enum processing_status
        varchar processing_message
        longtext payload
        datetime received_at
        datetime processed_at
    }

    PRODUK {
        int id_produk PK
        varchar kode_produk UK
        varchar nama_produk
        text deskripsi
        varchar gambar
        int harga_produk
    }

    JENIS_KAIN {
        int id_jenis_kain PK
        varchar nama_kain UK
        int harga_kain
    }

    WARNA {
        int id_warna PK
        varchar nama_warna
        varchar hex_color
    }

    VARIAN_BAJU {
        int id_varian PK
        varchar nama_varian UK
        int harga_varian
    }

    KOMBINASI_WARNA {
        int id_kombinasi_warna PK
        varchar nama_kombinasi_warna UK
        int harga_kombinasi_warna
    }

    MEDIA_CETAK {
        int id_media_cetak PK
        varchar nama_media_cetak UK
        int harga_media_cetak
    }

    PRODUK_JENIS_KAIN {
        int id_produk PK, FK
        int id_jenis_kain PK, FK
    }

    PRODUK_VARIAN_BAJU {
        int id_produk PK, FK
        int id_varian PK, FK
    }

    PRODUK_KOMBINASI_WARNA {
        int id_produk PK, FK
        int id_kombinasi_warna PK, FK
    }

    PRODUK_MEDIA_CETAK {
        int id_produk PK, FK
        int id_media_cetak PK, FK
    }

    JENIS_KAIN_WARNA {
        int id_jenis_kain PK, FK
        int id_warna PK, FK
    }

    USERS o|--o{ ORDERS : membuat
    ORDERS ||--o{ ORDER_DETAILS : memiliki
    ORDERS ||--o{ ORDER_PAYMENTS : dibayar_dengan
    ORDER_PAYMENTS o|--o{ PAYMENT_NOTIFICATION_LOGS : mencatat

    PRODUK o|--o{ ORDER_DETAILS : dipilih
    JENIS_KAIN o|--o{ ORDER_DETAILS : menggunakan
    WARNA o|--o{ ORDER_DETAILS : menggunakan
    VARIAN_BAJU o|--o{ ORDER_DETAILS : menggunakan
    KOMBINASI_WARNA o|--o{ ORDER_DETAILS : menggunakan
    MEDIA_CETAK o|--o{ ORDER_DETAILS : menggunakan

    PRODUK ||--o{ PRODUK_JENIS_KAIN : menyediakan
    JENIS_KAIN ||--o{ PRODUK_JENIS_KAIN : tersedia_pada
    PRODUK ||--o{ PRODUK_VARIAN_BAJU : menyediakan
    VARIAN_BAJU ||--o{ PRODUK_VARIAN_BAJU : tersedia_pada
    PRODUK ||--o{ PRODUK_KOMBINASI_WARNA : menyediakan
    KOMBINASI_WARNA ||--o{ PRODUK_KOMBINASI_WARNA : tersedia_pada
    PRODUK ||--o{ PRODUK_MEDIA_CETAK : menyediakan
    MEDIA_CETAK ||--o{ PRODUK_MEDIA_CETAK : tersedia_pada
    JENIS_KAIN ||--o{ JENIS_KAIN_WARNA : memiliki
    WARNA ||--o{ JENIS_KAIN_WARNA : tersedia_untuk
```

## Alur status order

```mermaid
flowchart LR
    A[Pesanan katalog] --> C[Menunggu DP]
    B[Pesanan custom] --> K[Menunggu Konfirmasi]
    K --> C
    C -->|DP terverifikasi| P[Proses]
    P --> L[Pelunasan]
    L -->|Pelunasan terverifikasi| S[Selesai]
    A -. dapat dibatalkan sebelum pembayaran .-> X[Batal]
    K -. dapat dibatalkan sebelum pembayaran .-> X
```

Keterangan: `PK` = primary key, `FK` = foreign key, dan `UK` = unique key.
