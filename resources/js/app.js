import './scroll-spy';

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

    // 3. Scroll-spy for home anchor links (reads data-home-route="1" on body)
    const isHomeRoute = document.body.dataset.homeRoute === '1';
    const navLinks = document.querySelectorAll('.nav-link[data-nav-target]');
    if (isHomeRoute && navLinks.length > 0) {
        const sections = Array.from(navLinks)
            .map((link) => document.getElementById(link.dataset.navTarget))
            .filter(Boolean);

        const setActiveNav = (targetId) => {
            navLinks.forEach((link) => {
                const indicator = link.querySelector('.nav-indicator');
                const active = link.dataset.navTarget === targetId;
                link.classList.toggle('text-[#bb0112]', active);
                link.classList.toggle('font-semibold', active);
                link.classList.toggle('text-slate-600', !active);
                link.classList.toggle('font-medium', !active);
                if (indicator) {
                    indicator.classList.toggle('w-6', active);
                    indicator.classList.toggle('opacity-100', active);
                    indicator.classList.toggle('w-0', !active);
                    indicator.classList.toggle('opacity-0', !active);
                }
            });
        };

        if (sections.length > 0) {
            const onScroll = () => {
                let current = sections[0].id;
                const scrollY = window.scrollY + 140;
                sections.forEach((sec) => {
                    if (sec.offsetTop <= scrollY) {
                        current = sec.id;
                    }
                });
                setActiveNav(current);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }
    }

    // 4. Password Visibility Toggle (login, register, reset-password, profile/edit)
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            const icon = btn.querySelector('.material-symbols-outlined');
            if (!input || !icon) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.textContent = isHidden ? 'visibility_off' : 'visibility';
        });
    });

    // 5. Live Password Strength Meter & Checklist (register & reset-password)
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
                charCounter.textContent = `${len} / 8 karakter`;
                charCounter.classList.toggle('text-emerald-600', allSatisfied);
                charCounter.classList.toggle('font-semibold', allSatisfied);
                charCounter.classList.toggle('text-slate-500', !allSatisfied);
            }
        };

        passwordInput.addEventListener('input', evaluatePassword);
        confirmInput.addEventListener('input', evaluatePassword);
        evaluatePassword();
    }

    // 6. Report Creation Form: Evidence File Preview & Nominatim Location Lookup (reports/create)
    const locationInput = document.getElementById('incident_location');
    const resultsBox = document.getElementById('location-results');
    const statusText = document.getElementById('location-status');
    const geolocateBtn = document.getElementById('btn-geolocate');
    const evidenceInput = document.getElementById('evidence');
    const evidenceFilename = document.getElementById('evidence-filename');

    if (evidenceInput && evidenceFilename) {
        evidenceInput.addEventListener('change', () => {
            if (evidenceInput.files && evidenceInput.files.length > 0) {
                evidenceFilename.textContent = 'Berkas terpilih: ' + evidenceInput.files[0].name;
                evidenceFilename.classList.add('text-navy', 'font-medium');
            }
        });
    }

    if (locationInput && resultsBox && statusText) {
        let debounceTimer = null;

        const renderLocations = (items) => {
            resultsBox.innerHTML = '';
            if (!items || items.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'px-4 py-3 text-xs text-slate-500';
                empty.textContent = 'Lokasi tidak ditemukan. Anda tetap dapat mengetik alamat secara manual.';
                resultsBox.appendChild(empty);
                resultsBox.classList.remove('hidden');
                return;
            }

            items.forEach((item) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-4 py-3 hover:bg-slate-50 flex items-start gap-2.5 transition-colors cursor-pointer';

                const icon = document.createElement('span');
                icon.className = 'material-symbols-outlined text-[18px] text-crimson shrink-0 mt-0.5';
                icon.textContent = 'place';

                const label = document.createElement('span');
                label.className = 'text-xs font-medium text-navy leading-relaxed';
                label.textContent = item.display_name;

                btn.appendChild(icon);
                btn.appendChild(label);

                btn.addEventListener('click', () => {
                    locationInput.value = item.display_name;
                    resultsBox.classList.add('hidden');
                    statusText.textContent = 'Lokasi dipilih dari peta OpenStreetMap.';
                });

                resultsBox.appendChild(btn);
            });

            resultsBox.classList.remove('hidden');
        };

        locationInput.addEventListener('input', () => {
            const query = locationInput.value.trim();
            clearTimeout(debounceTimer);

            if (query.length < 3) {
                resultsBox.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(async () => {
                try {
                    statusText.textContent = 'Mencari saran lokasi...';
                    const url = 'https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&limit=5&q=' + encodeURIComponent(query);
                    const res = await fetch(url, { headers: { Accept: 'application/json' } });
                    const data = await res.json();
                    renderLocations(data);
                    statusText.textContent = 'Pilih salah satu hasil atau lanjutkan mengetik manual.';
                } catch {
                    resultsBox.classList.add('hidden');
                    statusText.textContent = 'Gagal memuat saran otomatis. Silakan ketik alamat secara manual.';
                }
            }, 400);
        });

        document.addEventListener('click', (e) => {
            if (!locationInput.contains(e.target) && !resultsBox.contains(e.target)) {
                resultsBox.classList.add('hidden');
            }
        });

        if (geolocateBtn) {
            geolocateBtn.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    statusText.textContent = 'Browser Anda tidak mendukung fitur geolokasi.';
                    return;
                }
                statusText.textContent = 'Mengambil koordinat lokasi Anda...';
                navigator.geolocation.getCurrentPosition(
                    async (pos) => {
                        try {
                            const { latitude, longitude } = pos.coords;
                            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`;
                            const res = await fetch(url, { headers: { Accept: 'application/json' } });
                            const data = await res.json();
                            if (data && data.display_name) {
                                locationInput.value = data.display_name;
                                statusText.textContent = 'Alamat berhasil diisi berdasarkan lokasi Anda saat ini.';
                            } else {
                                locationInput.value = `${latitude.toFixed(5)}, ${longitude.toFixed(5)}`;
                                statusText.textContent = 'Koordinat lokasi berhasil diambil.';
                            }
                        } catch {
                            statusText.textContent = 'Gagal mengonversi koordinat ke alamat. Silakan ketik manual.';
                        }
                    },
                    () => {
                        statusText.textContent = 'Izin lokasi ditolak atau tidak tersedia.';
                    },
                    { enableHighAccuracy: true, timeout: 8000 }
                );
            });
        }
    }

    // 7. Admin Dashboard: Live Table Filter & Quick Verification Drawer (admin/dashboard)
    const adminSearchInput = document.getElementById('searchInput');
    const adminStatusFilter = document.getElementById('statusFilter');
    const adminCategoryFilter = document.getElementById('categoryFilter');
    const adminTableRows = document.querySelectorAll('#reportTableBody tr.report-row');

    if (adminSearchInput && adminStatusFilter && adminCategoryFilter && adminTableRows.length > 0) {
        const filterTable = () => {
            const query = adminSearchInput.value.toLowerCase();
            const status = adminStatusFilter.value;
            const category = adminCategoryFilter.value;

            adminTableRows.forEach((row) => {
                const ticket = (row.dataset.ticket || '').toLowerCase();
                const title = (row.dataset.title || '').toLowerCase();
                const rowStatus = row.dataset.status || '';
                const rowCategory = row.dataset.category || '';

                const matchesSearch = ticket.includes(query) || title.includes(query);
                const matchesStatus = !status || status === 'all' || rowStatus === status;
                const matchesCategory = !category || category === 'all' || rowCategory === category;

                row.classList.toggle('hidden', !(matchesSearch && matchesStatus && matchesCategory));
            });
        };

        adminSearchInput.addEventListener('input', filterTable);
        adminStatusFilter.addEventListener('change', filterTable);
        adminCategoryFilter.addEventListener('change', filterTable);
    }

    const verificationForm = document.getElementById('verificationForm');
    if (verificationForm) {
        document.querySelectorAll('[data-select-ticket]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const row = btn.closest('tr.report-row');
                if (!row) return;

                const reportId = row.dataset.id;
                const ticketCode = row.dataset.ticket;
                const currentStatus = row.dataset.status;
                const title = row.dataset.title;

                verificationForm.action = '/admin/laporan/' + reportId;

                const previewTitle = document.getElementById('previewTitle');
                const previewSummary = document.getElementById('previewSummary');
                const statusSelect = document.getElementById('statusSelect');
                const saveStatusBtn = document.getElementById('saveStatusBtn');
                const detailWrapper = document.getElementById('previewDetailWrapper');
                const detailLink = document.getElementById('previewDetailLink');
                const followUpNotes = document.getElementById('followUpNotes');

                if (previewTitle) previewTitle.textContent = 'Verifikasi Cepat — #' + ticketCode;
                if (previewSummary) previewSummary.textContent = title;
                if (statusSelect) statusSelect.value = currentStatus;
                if (saveStatusBtn) saveStatusBtn.disabled = false;

                adminTableRows.forEach((r) => {
                    r.classList.remove('bg-slate-50/90', 'ring-1', 'ring-inset', 'ring-[#131b2e]/15');
                    const rowBtn = r.querySelector('.row-action-btn');
                    if (rowBtn) {
                        rowBtn.classList.remove('bg-[#131b2e]', 'text-white', 'border-[#131b2e]');
                        rowBtn.classList.add('text-[#131b2e]', 'bg-white', 'border-slate-300');
                    }
                });

                row.classList.add('bg-slate-50/90', 'ring-1', 'ring-inset', 'ring-[#131b2e]/15');
                btn.classList.remove('text-[#131b2e]', 'bg-white', 'border-slate-300');
                btn.classList.add('bg-[#131b2e]', 'text-white', 'border-[#131b2e]');

                if (detailWrapper && detailLink) {
                    detailLink.href = '/laporan/' + reportId;
                    detailWrapper.classList.remove('hidden');
                }

                if (followUpNotes) followUpNotes.focus();
            });
        });
    }
});