document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('reports-filter-root');
    if (!root) return;

    const searchInput = document.getElementById('report-search-input');
    const statusSelect = document.getElementById('report-status-filter');
    const statusTabs = Array.from(root.querySelectorAll('[data-status-tab]'));
    const resetButtons = Array.from(root.querySelectorAll('[data-reset-report-filter]'));
    const reportItems = Array.from(root.querySelectorAll('[data-report-item]'));
    const desktopTableWrap = document.getElementById('reports-desktop-table-wrap');
    const mobileCardsWrap = document.getElementById('reports-mobile-cards');
    const emptyState = document.getElementById('report-filter-empty');

    if (reportItems.length === 0) return;

    let activeStatus = root.dataset.initialStatus || (statusSelect ? statusSelect.value : 'all') || 'all';

    const syncStatusControls = () => {
        if (statusSelect && statusSelect.value !== activeStatus) {
            statusSelect.value = activeStatus;
        }

        statusTabs.forEach((tab) => {
            const isActive = tab.dataset.statusTab === activeStatus;
            tab.setAttribute('aria-pressed', isActive ? 'true' : 'false');

            tab.classList.toggle('bg-[#0F172A]', isActive);
            tab.classList.toggle('text-white', isActive);
            tab.classList.toggle('border-[#0F172A]', isActive);
            tab.classList.toggle('bg-white', !isActive);
            tab.classList.toggle('text-slate-700', !isActive);
            tab.classList.toggle('border-slate-200', !isActive);
            tab.classList.toggle('hover:border-slate-300', !isActive);
            tab.classList.toggle('hover:bg-slate-50', !isActive);

            const countBadge = tab.querySelector('.filter-count');
            if (countBadge) {
                countBadge.classList.toggle('bg-white/20', isActive);
                countBadge.classList.toggle('text-white', isActive);
                countBadge.classList.toggle('bg-slate-100', !isActive);
                countBadge.classList.toggle('text-[#0F172A]', !isActive);
            }
        });
    };

    const applyFilter = () => {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const visibleIds = new Set();

        reportItems.forEach((item) => {
            const itemStatus = item.dataset.status || '';
            const haystack = (item.dataset.search || '').toLowerCase();

            const matchesStatus = activeStatus === 'all' || itemStatus === activeStatus;
            const matchesQuery = query === '' || haystack.includes(query);
            const visible = matchesStatus && matchesQuery;

            item.classList.toggle('hidden', !visible);

            if (visible) {
                const key = item.dataset.reportId || item;
                visibleIds.add(key);
            }
        });

        const visibleCount = visibleIds.size;

        // Jangan pernah mencabut class dasar 'hidden' dari #reports-desktop-table-wrap
        // agar tabel desktop tetap tersembunyi di layar mobile (< 768px).
        if (desktopTableWrap) {
            desktopTableWrap.classList.toggle('md:block', visibleCount > 0);
            desktopTableWrap.classList.toggle('md:hidden', visibleCount === 0);
        }

        // Pertahankan 'md:hidden' pada #reports-mobile-cards agar tidak bocor ke desktop.
        if (mobileCardsWrap) {
            mobileCardsWrap.classList.toggle('hidden', visibleCount === 0);
        }

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    };

    statusTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activeStatus = tab.dataset.statusTab || 'all';
            syncStatusControls();
            applyFilter();
        });
    });

    if (statusSelect) {
        statusSelect.addEventListener('change', () => {
            activeStatus = statusSelect.value || 'all';
            syncStatusControls();
            applyFilter();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    resetButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeStatus = 'all';
            if (searchInput) searchInput.value = '';
            syncStatusControls();
            applyFilter();
        });
    });

    syncStatusControls();
    applyFilter();
});