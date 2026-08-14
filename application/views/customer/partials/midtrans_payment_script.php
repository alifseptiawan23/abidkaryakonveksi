<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if (!empty($midtrans_configured)): ?>
    <!-- Client Key is public by design; Server Key is never rendered here. -->
    <script src="<?php echo htmlspecialchars($midtrans_snap_js_url, ENT_QUOTES, 'UTF-8'); ?>"
            data-client-key="<?php echo htmlspecialchars($midtrans_client_key, ENT_QUOTES, 'UTF-8'); ?>"></script>
    <script>
        (function () {
            var paymentButtons = document.querySelectorAll('.js-midtrans-pay');
            var csrfName = <?php echo json_encode(isset($payment_csrf_name) ? $payment_csrf_name : ''); ?>;
            var csrfHash = <?php echo json_encode(isset($payment_csrf_hash) ? $payment_csrf_hash : ''); ?>;

            function setMessage(button, message, type) {
                var container = button.closest('.history-card, .created-order-payment-card');
                var messageBox = container ? container.querySelector('.payment-message') : null;
                if (!messageBox) return;
                messageBox.className = 'payment-message ' + (type || '');
                messageBox.textContent = message || '';
            }

            function restoreButton(button) {
                button.disabled = false;
                button.innerHTML = '<i class="fas fa-qrcode"></i> ' + button.getAttribute('data-default-label');
            }

            function syncPaymentStatus(button, fallbackMessage, messageType) {
                var syncUrl = button.getAttribute('data-sync-url');
                if (!syncUrl) {
                    setMessage(button, fallbackMessage, messageType);
                    window.setTimeout(function () { window.location.reload(); }, 1800);
                    return;
                }

                var requestBody = new URLSearchParams();
                if (csrfName && csrfHash) requestBody.append(csrfName, csrfHash);

                setMessage(button, 'Memverifikasi pembayaran ke Midtrans...', 'is-warning');
                fetch(syncUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: requestBody.toString(),
                    credentials: 'same-origin'
                })
                .then(function (response) {
                    return response.json().then(function (payload) {
                        if (payload.csrf) csrfHash = payload.csrf.hash;
                        if (!response.ok) throw new Error(payload.message || 'Status belum dapat disinkronkan.');
                        return payload;
                    });
                })
                .then(function (payload) {
                    setMessage(button, payload.message || fallbackMessage, 'is-success');
                    window.setTimeout(function () { window.location.reload(); }, 1400);
                })
                .catch(function (error) {
                    setMessage(button, error.message, 'is-error');
                    window.setTimeout(function () { window.location.reload(); }, 2400);
                });
            }

            paymentButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    button.disabled = true;
                    button.textContent = 'Menyiapkan pembayaran...';
                    setMessage(button, '', '');

                    var requestBody = new URLSearchParams();
                    if (csrfName && csrfHash) requestBody.append(csrfName, csrfHash);

                    fetch(button.getAttribute('data-payment-url'), {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                        },
                        body: requestBody.toString(),
                        credentials: 'same-origin'
                    })
                    .then(function (response) {
                        return response.json().then(function (payload) {
                            if (payload.csrf) csrfHash = payload.csrf.hash;
                            if (!response.ok) {
                                throw new Error(payload.message || 'Pembayaran belum dapat dibuat.');
                            }
                            return payload;
                        });
                    })
                    .then(function (payload) {
                        if (!payload.snap_token || typeof window.snap === 'undefined') {
                            throw new Error('Snap Midtrans belum dapat dibuka.');
                        }

                        window.snap.pay(payload.snap_token, {
                            onSuccess: function () {
                                syncPaymentStatus(button, 'Pembayaran berhasil diverifikasi.', 'is-success');
                            },
                            onPending: function () {
                                syncPaymentStatus(button, 'Silakan selesaikan pembayaran sebelum batas waktu.', 'is-warning');
                            },
                            onError: function () {
                                restoreButton(button);
                                setMessage(button, 'Pembayaran gagal diproses. Silakan coba kembali.', 'is-error');
                            },
                            onClose: function () {
                                restoreButton(button);
                            }
                        });
                    })
                    .catch(function (error) {
                        restoreButton(button);
                        setMessage(button, error.message, 'is-error');
                    });
                });
            });

            // Auto-open only once per order in this browser session. The
            // visible button remains available when popup handling is blocked.
            var autoButton = document.querySelector('.js-midtrans-pay[data-auto-open="1"]');
            if (autoButton) {
                var autoOpenKey = 'midtrans-auto-open:' + autoButton.getAttribute('data-payment-url');
                if (!window.sessionStorage.getItem(autoOpenKey)) {
                    window.sessionStorage.setItem(autoOpenKey, '1');
                    window.setTimeout(function () { autoButton.click(); }, 350);
                }
            }
        })();
    </script>
<?php endif; ?>
