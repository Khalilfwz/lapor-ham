import './ui-interactions';
import './scroll-spy';
import './password-toggle';
import './file-upload';
import './report-filter';
import './location-autocomplete';
import './demo-byte-counter';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Admin Sidebar Drawer (layouts/admin)
    const adminSidebar = document.getElementById('admin-sidebar');
    const adminBackdrop = document.getElementById('admin-sidebar-backdrop');
    const adminOpenBtn = document.getElementById('admin-sidebar-open');
    const adminCloseBtn = document.getElementById('admin-sidebar-close');

    const toggleAdminSidebar = (open) => {
        if (!adminSidebar || !adminBackdrop) return;
        adminSidebar.classList.toggle('-translate-x-full', !open);
        adminBackdrop.classList.toggle('hidden', !open);
    };

    if (adminOpenBtn) adminOpenBtn.addEventListener('click', () => toggleAdminSidebar(true));
    if (adminCloseBtn) adminCloseBtn.addEventListener('click', () => toggleAdminSidebar(false));
    if (adminBackdrop) adminBackdrop.addEventListener('click', () => toggleAdminSidebar(false));

    // 2. Global [data-reveal] IntersectionObserver
    const revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.delay;
                    if (delay) {
                        entry.target.style.transitionDelay = delay + 'ms';
                    }
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
    }

    // 3. Live Password Strength Meter & Checklist (register & reset-password)
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const progressBar = document.getElementById('password-progress-bar');
    const charCounter = document.getElementById('password-char-counter');

    if (passwordInput && confirmInput && (progressBar || charCounter)) {
        const rules = {
            length: document.getElementById('rule-length'),
            case: document.getElementById('rule-case'),
            number: document.getElementById('rule-number'),
            match: document.getElementById('rule-match'),
        };

        const updateRuleRow = (el, passed) => {
            if (!el) return;
            const icon = el.querySelector('.rule-icon');
            el.classList.toggle('text-slate-800', passed);
            el.classList.toggle('font-medium', passed);
            el.classList.toggle('text-slate-500', !passed);

            if (icon) {
                icon.textContent = passed ? 'check_circle' : 'radio_button_unchecked';
                icon.classList.toggle('text-emerald-600', passed);
                icon.classList.toggle('text-slate-400', !passed);
            }
        };

        const evaluatePassword = () => {
            const val = passwordInput.value;
            const confirmVal = confirmInput.value;
            const len = val.length;

            const hasLength = len >= 8;
            const hasCase = /[A-Z]/.test(val) && /[a-z]/.test(val);
            const hasNumber = /[0-9]/.test(val);
            const hasMatch = len > 0 && val === confirmVal;
            const allSatisfied = hasLength && hasCase && hasNumber && hasMatch;

            updateRuleRow(rules.length, hasLength);
            updateRuleRow(rules.case, hasCase);
            updateRuleRow(rules.number, hasNumber);
            updateRuleRow(rules.match, hasMatch);

            if (progressBar) {
                const percent = Math.min((len / 8) * 100, 100);
                progressBar.style.width = `${percent}%`;
                progressBar.classList.toggle('bg-emerald-500', allSatisfied);
                progressBar.classList.toggle('bg-[#bb0112]', !allSatisfied);
            }

            if (charCounter) {
                const unit = charCounter.dataset.counterUnit || (document.documentElement.lang === 'en' ? 'characters' : 'karakter');
                charCounter.textContent = `${len} / 8 ${unit}`;
                charCounter.classList.toggle('text-emerald-600', allSatisfied);
                charCounter.classList.toggle('font-semibold', allSatisfied);
                charCounter.classList.toggle('text-slate-500', !allSatisfied);
            }
        };

        passwordInput.addEventListener('input', evaluatePassword);
        confirmInput.addEventListener('input', evaluatePassword);
        evaluatePassword();
    }

    // 4. Admin Dashboard: Live Filter & Full-Width Quick Verification Panel (admin/dashboard)
    const adminSearchInput = document.getElementById('searchInput');
    const adminStatusFilter = document.getElementById('statusFilter');
    const adminCategoryFilter = document.getElementById('categoryFilter');
    const adminDesktopWrap = document.getElementById('admin-desktop-table-wrap');
    const adminMobileWrap = document.getElementById('admin-mobile-cards');
    const adminFilterEmpty = document.getElementById('admin-filter-empty');
    const adminTableRows = Array.from(document.querySelectorAll('#reportTableBody tr.report-row'));
    const adminMobileCards = Array.from(document.querySelectorAll('#admin-mobile-cards article.report-card'));
    const adminAllItems = [...adminTableRows, ...adminMobileCards];

    const isSameOriginUrl = (candidate) => {
        if (!candidate) return false;
        try {
            const parsed = new URL(candidate, window.location.origin);
            return parsed.origin === window.location.origin;
        } catch {
            return false;
        }
    };

    if (adminSearchInput && adminStatusFilter && adminCategoryFilter && adminAllItems.length > 0) {
        const filterAdminItems = () => {
            const query = adminSearchInput.value.trim().toLowerCase();
            const status = adminStatusFilter.value;
            const category = adminCategoryFilter.value;
            const visibleIds = new Set();

            adminAllItems.forEach((item) => {
                const ticket = (item.dataset.ticket || '').toLowerCase();
                const title = (item.dataset.title || '').toLowerCase();
                const location = (item.dataset.location || '').toLowerCase();
                const rowStatus = item.dataset.status || '';
                const rowCategory = item.dataset.category || '';

                const matchesSearch = query === '' || ticket.includes(query) || title.includes(query) || location.includes(query);
                const matchesStatus = !status || status === 'all' || rowStatus === status;
                const matchesCategory = !category || category === 'all' || rowCategory === category;
                const visible = matchesSearch && matchesStatus && matchesCategory;

                item.classList.toggle('hidden', !visible);
                if (visible) {
                    visibleIds.add(item.dataset.id || item);
                }
            });

            const visibleCount = visibleIds.size;

            if (adminDesktopWrap) {
                adminDesktopWrap.classList.toggle('md:block', visibleCount > 0);
                adminDesktopWrap.classList.toggle('md:hidden', visibleCount === 0);
            }

            if (adminMobileWrap) {
                adminMobileWrap.classList.toggle('hidden', visibleCount === 0);
            }

            if (adminFilterEmpty) {
                adminFilterEmpty.classList.toggle('hidden', visibleCount > 0);
            }
        };

        adminSearchInput.addEventListener('input', filterAdminItems);
        adminStatusFilter.addEventListener('change', filterAdminItems);
        adminCategoryFilter.addEventListener('change', filterAdminItems);
    }

    const verificationForm = document.getElementById('verificationForm');
    const verificationPanel = document.getElementById('quick-verification-panel');

    if (verificationForm) {
        const previewTicket = document.getElementById('previewTicket');
        const previewTitle = document.getElementById('previewTitle');
        const previewSummary = document.getElementById('previewSummary');
        const previewReporter = document.getElementById('previewReporter');
        const previewMaskedNik = document.getElementById('previewMaskedNik');
        const previewMaskedPhone = document.getElementById('previewMaskedPhone');
        const previewLocation = document.getElementById('previewLocation');
        const previewDate = document.getElementById('previewDate');
        const statusSelect = document.getElementById('statusSelect');
        const saveStatusBtn = document.getElementById('saveStatusBtn');
        const detailWrapper = document.getElementById('previewDetailWrapper');
        const detailLink = document.getElementById('previewDetailLink');
        const followUpNotes = document.getElementById('followUpNotes');
        const headingPrefix = (previewTitle && previewTitle.dataset.headingPrefix) ? previewTitle.dataset.headingPrefix : '';

        document.querySelectorAll('[data-select-ticket]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const container = btn.closest('tr.report-row, article.report-card');
                if (!container) return;

                const reportId = container.dataset.id || '';
                const ticketCode = container.dataset.ticket || '';
                const currentStatus = container.dataset.status || '';
                const title = container.dataset.title || '';
                const reporter = container.dataset.reporter || '-';
                const maskedNik = container.dataset.maskedNik || '-';
                const maskedPhone = container.dataset.maskedPhone || '-';
                const location = container.dataset.location || '-';
                const date = container.dataset.date || '-';
                const actionUrl = container.dataset.actionUrl || '';
                const detailUrl = container.dataset.detailUrl || '';

                if (isSameOriginUrl(actionUrl)) {
                    verificationForm.action = new URL(actionUrl, window.location.origin).toString();
                }

                if (previewTicket) {
                    previewTicket.textContent = ticketCode ? '#' + ticketCode : '';
                    previewTicket.classList.toggle('hidden', ticketCode === '');
                }
                if (previewTitle) {
                    previewTitle.textContent = headingPrefix
                        ? `${headingPrefix} — #${ticketCode}`
                        : `#${ticketCode}`;
                }
                if (previewSummary) previewSummary.textContent = title;
                if (previewReporter) previewReporter.textContent = reporter;
                if (previewMaskedNik) previewMaskedNik.textContent = maskedNik;
                if (previewMaskedPhone) previewMaskedPhone.textContent = maskedPhone;
                if (previewLocation) previewLocation.textContent = location;
                if (previewDate) previewDate.textContent = date;
                if (statusSelect && currentStatus) statusSelect.value = currentStatus;
                if (saveStatusBtn) saveStatusBtn.disabled = false;

                adminTableRows.forEach((r) => {
                    const isSelected = r.dataset.id === reportId;
                    r.classList.toggle('bg-slate-50/90', isSelected);
                    r.classList.toggle('ring-1', isSelected);
                    r.classList.toggle('ring-inset', isSelected);
                    r.classList.toggle('ring-[#131b2e]/15', isSelected);
                    const rowBtn = r.querySelector('.row-action-btn');
                    if (rowBtn) {
                        rowBtn.classList.toggle('bg-[#131b2e]', isSelected);
                        rowBtn.classList.toggle('text-white', isSelected);
                        rowBtn.classList.toggle('border-[#131b2e]', isSelected);
                        rowBtn.classList.toggle('text-[#131b2e]', !isSelected);
                        rowBtn.classList.toggle('bg-white', !isSelected);
                        rowBtn.classList.toggle('border-slate-300', !isSelected);
                    }
                });

                adminMobileCards.forEach((card) => {
                    const isSelected = card.dataset.id === reportId;
                    card.classList.toggle('ring-1', isSelected);
                    card.classList.toggle('ring-[#131b2e]/25', isSelected);
                    const cardBtn = card.querySelector('.row-action-btn');
                    if (cardBtn) {
                        cardBtn.classList.toggle('bg-[#131b2e]', isSelected);
                        cardBtn.classList.toggle('text-white', isSelected);
                        cardBtn.classList.toggle('border-[#131b2e]', isSelected);
                        cardBtn.classList.toggle('text-[#131b2e]', !isSelected);
                        cardBtn.classList.toggle('bg-white', !isSelected);
                        cardBtn.classList.toggle('border-slate-300', !isSelected);
                    }
                });

                if (detailWrapper && detailLink && isSameOriginUrl(detailUrl)) {
                    detailLink.href = new URL(detailUrl, window.location.origin).toString();
                    detailLink.removeAttribute('target');
                    detailWrapper.classList.remove('hidden');
                }

                if (verificationPanel) {
                    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    verificationPanel.scrollIntoView({
                        behavior: prefersReduced ? 'auto' : 'smooth',
                        block: 'start',
                    });
                }

                if (followUpNotes) {
                    followUpNotes.focus({ preventScroll: true });
                }
            });
        });
    }
});