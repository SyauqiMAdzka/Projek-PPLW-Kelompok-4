
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('dashboardWrapper');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainSidebar = document.querySelector('.main-sidebar');

    if (!wrapper) return;

    const menuSearch = document.getElementById('sidebarMenuSearch');
    const menuList = document.getElementById('sidebarMenuList');
    const noMenuResults = document.getElementById('sidebarSearchEmpty');

    if (menuSearch && menuList && noMenuResults) {
        const menuItems = Array.from(menuList.querySelectorAll('.menu-item'));
        const menuLabels = Array.from(menuList.querySelectorAll('.menu-label'));

        function filterMenus() {
            const query = menuSearch.value.trim().toLocaleLowerCase('id');
            const matchingItems = menuItems.filter(function (item) {
                const matches = item.textContent.trim().toLocaleLowerCase('id').includes(query);
                item.hidden = !matches;
                return matches;
            });

            menuLabels.forEach(function (label) {
                if (!query) {
                    label.hidden = false;
                    return;
                }

                let sibling = label.nextElementSibling;
                let hasVisibleMenuItem = false;

                while (sibling && !sibling.classList.contains('menu-label')) {
                    if (sibling.classList.contains('menu-item') && !sibling.hidden) {
                        hasVisibleMenuItem = true;
                        break;
                    }

                    sibling = sibling.nextElementSibling;
                }

                label.hidden = !hasVisibleMenuItem;
            });

            noMenuResults.hidden = matchingItems.length > 0;
            return matchingItems;
        }

        menuSearch.addEventListener('input', filterMenus);
        menuSearch.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                menuSearch.value = '';
                filterMenus();
                return;
            }

            if (event.key === 'Enter') {
                const query = menuSearch.value.trim().toLocaleLowerCase('id');
                const matchingItems = filterMenus();
                const exactMatch = matchingItems.find(function (item) {
                    return item.textContent.trim().toLocaleLowerCase('id') === query;
                });
                const target = exactMatch || (matchingItems.length === 1 ? matchingItems[0] : null);

                if (target) {
                    window.location.assign(target.href);
                }
            }
        });
    }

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
