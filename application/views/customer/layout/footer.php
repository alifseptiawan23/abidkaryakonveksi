            </div>

            <footer class="customer-footer">
                <div class="footer-brand">
                    <strong>PT. Abid Karya Konveksi</strong>
                    <span>Portal ini membantu Anda melihat produk, mengirim pesanan, dan memeriksa riwayat order dengan lebih mudah.</span>
                </div>
                <div class="footer-links">
                    <a href="<?php echo site_url('user/dashboard'); ?>">Beranda</a>
                    <a href="<?php echo site_url('user/katalog'); ?>">Lihat Produk</a>
                    <a href="<?php echo site_url('user/history'); ?>">Riwayat Pesanan</a>
                </div>
                <div class="footer-social">
                    <a href="https://wa.me/62895428301018" target="_blank" rel="noopener" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://instagram.com/abidkaryakonveksi" target="_blank" rel="noopener" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="mailto:halo@abidkonveksi.com" aria-label="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </footer>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    (function () {
        var navToggle = document.getElementById('customerNavToggle');
        var navMenu = document.getElementById('customerNavbarMenu');
        var contactToggle = document.getElementById('customerContactToggle');
        var contactMenu = document.getElementById('customerContactMenu');
        var accountToggle = document.getElementById('customerAccountToggle');
        var accountMenu = document.getElementById('customerAccountMenu');
        var loginOrderLinks = document.querySelectorAll('.requires-login-order');
        var receiptTriggers = document.querySelectorAll('.receipt-preview-trigger');

        if (navToggle && navMenu) {
            navToggle.addEventListener('click', function () {
                var isOpen = navMenu.classList.toggle('is-open');
                navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }

        if (contactToggle && contactMenu) {
            contactToggle.addEventListener('click', function () {
                var isOpen = contactMenu.classList.toggle('is-open');
                contactToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (event) {
                if (!contactMenu.contains(event.target)) {
                    contactMenu.classList.remove('is-open');
                    contactToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }

        if (accountToggle && accountMenu) {
            accountToggle.addEventListener('click', function () {
                var isOpen = accountMenu.classList.toggle('is-open');
                accountToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (event) {
                if (!accountMenu.contains(event.target)) {
                    accountMenu.classList.remove('is-open');
                    accountToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }

        loginOrderLinks.forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                var message = link.getAttribute('data-login-message') || 'Silakan login terlebih dahulu untuk melanjutkan pemesanan.';
                var redirectUrl = link.getAttribute('data-login-url') || link.getAttribute('href');
                window.alert(message);
                if (redirectUrl) {
                    window.location.href = redirectUrl;
                }
            });
        });

        receiptTriggers.forEach(function (button) {
            button.addEventListener('click', function () {
                var targetId = button.getAttribute('data-receipt-target');
                var preview = targetId ? document.getElementById(targetId) : null;

                if (preview) {
                    if (preview.parentNode !== document.body) {
                        document.body.appendChild(preview);
                    }

                    preview.removeAttribute('hidden');
                    preview.classList.add('is-open');
                    preview.setAttribute('aria-hidden', 'false');
                }
            });
        });

        document.querySelectorAll('.receipt-preview-overlay').forEach(function (preview) {
            preview.addEventListener('click', function (event) {
                if (event.target === preview || event.target.classList.contains('receipt-preview-close')) {
                    preview.classList.remove('is-open');
                    preview.setAttribute('aria-hidden', 'true');
                    preview.setAttribute('hidden', 'hidden');
                }

                if (event.target.classList.contains('receipt-preview-print') || event.target.closest('.receipt-preview-print')) {
                    var receiptSheet = preview.querySelector('.receipt-sheet');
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
        });
    })();
</script>
</body>
</html>
