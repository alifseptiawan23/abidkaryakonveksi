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
        var toggleButton = document.getElementById('sidebarToggleCustomer');
        var sidebar = document.getElementById('customerSidebar');
        var loginOrderLinks = document.querySelectorAll('.requires-login-order');

        if (!toggleButton || !sidebar) {
        } else {
            toggleButton.addEventListener('click', function () {
                sidebar.classList.toggle('is-open');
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
    })();
</script>
</body>
</html>
