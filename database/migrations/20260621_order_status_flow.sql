-- Alur status order:
-- Menunggu Konfirmasi (custom) -> Menunggu DP -> Proses -> Pelunasan -> Selesai
-- Backup database sebelum menjalankan karena ALTER TABLE melakukan implicit commit.

SET @requires_confirmation_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'requires_confirmation'
);
SET @requires_confirmation_sql = IF(
    @requires_confirmation_exists = 0,
    'ALTER TABLE orders ADD COLUMN requires_confirmation TINYINT(1) NOT NULL DEFAULT 0 AFTER status',
    'SELECT 1'
);
PREPARE requires_confirmation_statement FROM @requires_confirmation_sql;
EXECUTE requires_confirmation_statement;
DEALLOCATE PREPARE requires_confirmation_statement;

-- Izinkan nama lama dan baru selama data dimigrasikan.
ALTER TABLE orders
    MODIFY status ENUM(
        'Menunggu Konfirmasi',
        'Menunggu Pembayaran',
        'Menunggu DP',
        'Proses',
        'Siap Diambil',
        'Pelunasan',
        'Selesai',
        'Batal'
    ) NOT NULL DEFAULT 'Menunggu DP';

UPDATE orders
SET requires_confirmation = 1
WHERE status = 'Menunggu Konfirmasi';

UPDATE orders
SET status = 'Menunggu DP'
WHERE status = 'Menunggu Pembayaran';

UPDATE orders
SET status = 'Pelunasan'
WHERE status = 'Siap Diambil';

-- Jangan pernah menebak bahwa DP sudah dibayar. Order produksi tanpa bukti
-- transaksi sukses dikembalikan ke tahap DP.
UPDATE orders o
LEFT JOIN (
    SELECT id_order
    FROM order_payments
    WHERE payment_stage = 'dp'
      AND transaction_status IN ('capture', 'settlement')
      AND COALESCE(fraud_status, '') NOT IN ('challenge', 'deny')
    GROUP BY id_order
) paid_dp ON paid_dp.id_order = o.id
SET o.status = 'Menunggu DP'
WHERE o.status IN ('Proses', 'Pelunasan')
  AND o.payment_status IN ('unpaid', 'dp_pending')
  AND paid_dp.id_order IS NULL;

-- Rekonsiliasi hanya berdasarkan transaksi Midtrans yang benar-benar sukses.
UPDATE orders o
JOIN (
    SELECT
        id_order,
        MAX(payment_stage = 'dp'
            AND transaction_status IN ('capture', 'settlement')
            AND COALESCE(fraud_status, '') NOT IN ('challenge', 'deny')) AS dp_ok,
        MAX(payment_stage = 'pelunasan'
            AND transaction_status IN ('capture', 'settlement')
            AND COALESCE(fraud_status, '') NOT IN ('challenge', 'deny')) AS final_ok
    FROM order_payments
    GROUP BY id_order
) payment_result ON payment_result.id_order = o.id
SET
    o.payment_status = CASE
        WHEN payment_result.final_ok = 1 THEN 'paid'
        WHEN payment_result.dp_ok = 1 THEN 'dp_paid'
        ELSE o.payment_status
    END,
    o.status = CASE
        WHEN payment_result.final_ok = 1 THEN 'Selesai'
        WHEN payment_result.dp_ok = 1 AND o.status IN ('Menunggu Konfirmasi', 'Menunggu DP') THEN 'Proses'
        ELSE o.status
    END,
    o.payment_completed_at = CASE
        WHEN payment_result.final_ok = 1 THEN COALESCE(o.payment_completed_at, NOW())
        ELSE o.payment_completed_at
    END
WHERE o.status <> 'Batal'
  AND (payment_result.dp_ok = 1 OR payment_result.final_ok = 1);

UPDATE orders
SET price_locked_at = COALESCE(price_locked_at, updated_at, created_at, NOW())
WHERE status = 'Menunggu DP';

-- Setelah seluruh data lama bersih, batasi ENUM ke status resmi.
ALTER TABLE orders
    MODIFY status ENUM(
        'Menunggu Konfirmasi',
        'Menunggu DP',
        'Proses',
        'Pelunasan',
        'Selesai',
        'Batal'
    ) NOT NULL DEFAULT 'Menunggu DP';

-- Audit akhir: hasil query ini idealnya kosong.
SELECT id, no_transaksi, status, payment_status
FROM orders
WHERE (status IN ('Proses', 'Pelunasan') AND payment_status IN ('unpaid', 'dp_pending'))
   OR (status = 'Selesai' AND payment_status <> 'paid');
