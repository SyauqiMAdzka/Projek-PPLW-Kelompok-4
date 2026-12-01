
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('dashboardWrapper');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainSidebar = document.querySelector('.main-sidebar');

    if (!wrapper) return;

    // =====================================
    // SIDEBAR COLLAPSE DESKTOP
    // =====================================

    if (sidebarToggle) {
        const savedMode = localStorage.getItem('sidebarMode');

        if (savedMode === 'collapsed') {
            wrapper.classList.add('sidebar-collapsed');
            sidebarToggle.setAttribute('aria-expanded', 'false');
        }

        sidebarToggle.addEventListener('click', function () {
            wrapper.classList.toggle('sidebar-collapsed');

            const isCollapsed = wrapper.classList.contains('sidebar-collapsed');

            localStorage.setItem(
                'sidebarMode',
                isCollapsed ? 'collapsed' : 'expanded'
            );

            sidebarToggle.setAttribute(
                'aria-expanded',
                String(!isCollapsed)
            );
        });
    }

    // =====================================
    // MOBILE SIDEBAR
    // =====================================

    if (mobileMenuToggle && mainSidebar) {
        // Buat overlay untuk menutup sidebar
        const overlay = document.createElement('div');

        overlay.classList.add('mobile-sidebar-overlay');
        overlay.setAttribute('aria-hidden', 'true');

        document.body.appendChild(overlay);

        function openMobileSidebar() {
            wrapper.classList.add('mobile-sidebar-open');
            mobileMenuToggle.setAttribute('aria-expanded', 'true');
            overlay.classList.add('show');
        }

        function closeMobileSidebar() {
            wrapper.classList.remove('mobile-sidebar-open');
            mobileMenuToggle.setAttribute('aria-expanded', 'false');
            overlay.classList.remove('show');
        }

        mobileMenuToggle.addEventListener('click', function () {
            const isOpen = wrapper.classList.contains('mobile-sidebar-open');

            if (isOpen) {
                closeMobileSidebar();
            } else {
                openMobileSidebar();
            }
        });

        // Klik area luar sidebar
        overlay.addEventListener('click', closeMobileSidebar);

        // Tutup dengan tombol Escape
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMobileSidebar();
            }
        });

        // Tutup setelah memilih menu
        mainSidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMobileSidebar);
        });

        // Bersihkan kondisi mobile ketika kembali ke desktop
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeMobileSidebar();
            }
        });
    }
});
