
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('dashboardWrapper');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');

    if (!wrapper) return;

    // Mode sidebar: normal atau ikon saja
    if (sidebarToggle) {
        const savedMode = localStorage.getItem('sidebarMode');

        if (savedMode === 'collapsed') {
            wrapper.classList.add('sidebar-collapsed');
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

    // Menu sidebar pada layar HP
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function () {
            wrapper.classList.toggle('mobile-sidebar-open');
        });
    }
});
//
