<footer class="admin-footer mt-auto">
    <div class="container-fluid px-4">
        <div class="admin-footer-inner">
            <div>
                <strong>PT. Abid Karya Konveksi</strong>
                <p class="mb-0">Halaman admin untuk data produk, customer, dan pesanan.</p>
            </div>
        </div>
    </div>
</footer>
</div>
</div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="<?php echo base_url('assets/js/admin/scripts.js'); ?>"></script>
        <script src="<?php echo base_url('assets/js/admin/order-notifications.js'); ?>"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="<?php echo base_url('assets/js/admin/datatables-simple-demo.js'); ?>"></script>
        <script>
            (function () {
                document.addEventListener('click', function (event) {
                    var trigger = event.target.closest('.receipt-preview-trigger');
                    var previewClose = event.target.closest('.receipt-preview-close');
                    var previewPrint = event.target.closest('.receipt-preview-print');
                    var overlay = event.target.classList.contains('receipt-preview-overlay') ? event.target : event.target.closest('.receipt-preview-overlay');

                    if (trigger) {
                        var targetId = trigger.getAttribute('data-receipt-target');
                        var preview = targetId ? document.getElementById(targetId) : null;

                        if (preview) {
                            if (preview.parentNode !== document.body) {
                                document.body.appendChild(preview);
                            }

                            preview.removeAttribute('hidden');
                            preview.classList.add('is-open');
                            preview.setAttribute('aria-hidden', 'false');
                        }
                    }

                    if (previewClose && overlay) {
                        overlay.classList.remove('is-open');
                        overlay.setAttribute('aria-hidden', 'true');
                        overlay.setAttribute('hidden', 'hidden');
                    }

                    if (event.target.classList.contains('receipt-preview-overlay')) {
                        event.target.classList.remove('is-open');
                        event.target.setAttribute('aria-hidden', 'true');
                        event.target.setAttribute('hidden', 'hidden');
                    }

                    if (previewPrint && overlay) {
                        var receiptSheet = overlay.querySelector('.receipt-sheet');
                        var printMount = document.getElementById('receiptPrintMount');

                        if (!printMount) {
                            printMount = document.createElement('div');
                            printMount.id = 'receiptPrintMount';
                            document.body.appendChild(printMount);
                        }

                        printMount.innerHTML = '';

                        if (receiptSheet) {
                            printMount.appendChild(receiptSheet.cloneNode(true));
                        }

                        document.body.classList.add('receipt-printing');
                        window.print();
                        window.setTimeout(function () {
                            document.body.classList.remove('receipt-printing');
                            printMount.innerHTML = '';
                        }, 400);
                    }
                });
            })();
        </script>

</body>
</html>
