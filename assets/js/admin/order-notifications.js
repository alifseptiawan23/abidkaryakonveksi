(function () {
    var root = document.querySelector('[data-notification-root]');

    if (!root) {
        return;
    }

    var toggle = root.querySelector('[data-notification-toggle]');
    var menu = root.querySelector('[data-notification-menu]');
    var badge = root.querySelector('[data-notification-badge]');
    var list = root.querySelector('[data-notification-list]');
    var clearButton = root.querySelector('[data-notification-clear]');
    var endpoint = toggle ? toggle.getAttribute('data-notification-url') : '';
    var storageKey = 'abidkonveksi:lastSeenOrderId';
    var unreadItems = [];
    var pollTimer = null;

    /**
     * Mengubah teks menjadi aman sebelum dimasukkan ke HTML.
     */
    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    /**
     * Mengambil ID order terakhir yang sudah dilihat dari browser admin.
     */
    function getLastSeenId() {
        return parseInt(window.localStorage.getItem(storageKey) || '0', 10) || 0;
    }

    /**
     * Menyimpan ID order terakhir agar order lama tidak muncul berulang.
     */
    function setLastSeenId(id) {
        window.localStorage.setItem(storageKey, String(Math.max(0, parseInt(id || 0, 10))));
    }

    /**
     * Memperbarui badge angka notifikasi pada tombol bell.
     */
    function updateBadge() {
        if (!badge || !toggle) {
            return;
        }

        if (unreadItems.length > 0) {
            badge.textContent = unreadItems.length > 99 ? '99+' : String(unreadItems.length);
            badge.removeAttribute('hidden');
            toggle.classList.add('has-new');
            return;
        }

        badge.setAttribute('hidden', 'hidden');
        toggle.classList.remove('has-new');
    }

    /**
     * Menggambar isi dropdown notifikasi berdasarkan order yang belum dibaca.
     */
    function renderList() {
        if (!list) {
            return;
        }

        if (unreadItems.length === 0) {
            list.innerHTML = '<p class="admin-notification-empty">Belum ada order baru.</p>';
            return;
        }

        list.innerHTML = unreadItems.map(function (item) {
            return [
                '<a class="admin-notification-item" href="' + escapeHtml(item.url) + '">',
                    '<strong>' + escapeHtml(item.no_transaksi) + ' - ' + escapeHtml(item.nama_customer) + '</strong>',
                    '<span>' + escapeHtml(item.nama_produk) + ' | ' + escapeHtml(item.jumlah) + ' pcs | ' + escapeHtml(item.status) + '</span>',
                '</a>'
            ].join('');
        }).join('');
    }

    /**
     * Menampilkan toast singkat ketika order baru masuk saat admin sedang membuka halaman.
     */
    function showToast(item) {
        var previousToast = document.querySelector('.admin-notification-toast');

        if (previousToast) {
            previousToast.remove();
        }

        var toast = document.createElement('div');
        toast.className = 'admin-notification-toast';
        toast.innerHTML = [
            '<strong>Order baru masuk</strong>',
            '<span>' + escapeHtml(item.no_transaksi) + ' dari ' + escapeHtml(item.nama_customer) + '</span>'
        ].join('');
        document.body.appendChild(toast);

        window.setTimeout(function () {
            toast.remove();
        }, 5000);
    }

    /**
     * Menandai semua notifikasi sebagai sudah dibaca di browser admin ini.
     */
    function markAllAsRead(latestId) {
        setLastSeenId(latestId || getLastSeenId());
        unreadItems = [];
        renderList();
        updateBadge();
    }

    /**
     * Mengambil order terbaru dari server dengan interval polling ringan.
     */
    function fetchNotifications(isInitialLoad) {
        var lastSeenId = getLastSeenId();

        if (!endpoint) {
            return;
        }

        fetch(endpoint + '?after_id=' + encodeURIComponent(lastSeenId), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (payload) {
                if (!payload || !payload.success) {
                    return;
                }

                if (isInitialLoad && lastSeenId === 0) {
                    setLastSeenId(payload.latest_id || 0);
                    return;
                }

                if (payload.items && payload.items.length > 0) {
                    unreadItems = payload.items.concat(unreadItems).slice(0, 10);
                    setLastSeenId(payload.latest_id || payload.items[0].id);
                    renderList();
                    updateBadge();
                    showToast(payload.items[0]);
                }
            })
            .catch(function () {
                // Koneksi polling gagal dibiarkan diam agar tidak mengganggu kerja admin.
            });
    }

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var isHidden = menu.hasAttribute('hidden');
            menu.toggleAttribute('hidden', !isHidden);
            toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        });
    }

    if (clearButton) {
        clearButton.addEventListener('click', function () {
            markAllAsRead(getLastSeenId());
        });
    }

    document.addEventListener('click', function (event) {
        if (menu && !root.contains(event.target)) {
            menu.setAttribute('hidden', 'hidden');
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        }
    });

    renderList();
    updateBadge();
    fetchNotifications(true);
    pollTimer = window.setInterval(function () {
        fetchNotifications(false);
    }, 15000);

    window.addEventListener('beforeunload', function () {
        if (pollTimer) {
            window.clearInterval(pollTimer);
        }
    });
})();
