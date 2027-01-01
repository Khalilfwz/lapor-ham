document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('incident_location');
    if (!input) return;

    const listboxId = input.getAttribute('aria-controls') || 'incident-location-listbox';
    const listbox = document.getElementById(listboxId);
    if (!listbox) return;

    const wrapper = input.closest('[data-location-combobox]') || input.parentElement;
    const rawUrl = input.dataset.wilayahUrl || '';
    const emptyLabel = input.dataset.msgEmpty || '';
    const MIN_CHARS = 2;
    const MAX_RESULTS = 8;
    const DEBOUNCE_MS = 120;

    let cachedLocations = null;
    let fetchPromise = null;
    let debounceTimer = null;
    let currentMatches = [];
    let activeIndex = -1;
    let isOpen = false;

    const isSameOriginUrl = (candidate) => {
        if (!candidate) return false;
        try {
            const parsed = new URL(candidate, window.location.origin);
            return parsed.origin === window.location.origin;
        } catch {
            return false;
        }
    };

    const loadDataset = () => {
        if (cachedLocations !== null) {
            return Promise.resolve(cachedLocations);
        }
        if (fetchPromise !== null) {
            return fetchPromise;
        }
        if (!isSameOriginUrl(rawUrl)) {
            cachedLocations = [];
            return Promise.resolve(cachedLocations);
        }

        const safeUrl = new URL(rawUrl, window.location.origin).toString();
        fetchPromise = fetch(safeUrl, {
            method: 'GET',
            headers: { Accept: 'application/json' },
            credentials: 'same-origin',
        })
            .then((res) => {
                if (!res.ok) return [];
                return res.json();
            })
            .then((data) => {
                if (!Array.isArray(data)) return [];
                cachedLocations = data.filter((item) => typeof item === 'string' && item.trim() !== '');
                return cachedLocations;
            })
            .catch(() => {
                cachedLocations = [];
                return cachedLocations;
            });

        return fetchPromise;
    };

    const closeListbox = () => {
        isOpen = false;
        activeIndex = -1;
        listbox.classList.add('hidden');
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
    };

    const openListbox = () => {
        isOpen = true;
        listbox.classList.remove('hidden');
        input.setAttribute('aria-expanded', 'true');
    };

    const updateActiveOption = () => {
        const optionEls = listbox.querySelectorAll('[role="option"]');
        optionEls.forEach((el, idx) => {
            const isSelected = idx === activeIndex;
            el.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            el.classList.toggle('bg-slate-100', isSelected);
            el.classList.toggle('text-[#131b2e]', isSelected);
            if (isSelected) {
                input.setAttribute('aria-activedescendant', el.id);
                el.scrollIntoView({ block: 'nearest' });
            }
        });

        if (activeIndex < 0) {
            input.removeAttribute('aria-activedescendant');
        }
    };

    const selectOption = (value) => {
        input.value = value;
        closeListbox();
        input.focus();
        const end = value.length;
        try {
            input.setSelectionRange(end, end);
        } catch {
            // Abaikan bila browser menolak selection range.
        }
    };

    const renderMatches = (matches) => {
        listbox.replaceChildren();
        currentMatches = matches;
        activeIndex = -1;

        if (matches.length === 0) {
            if (!emptyLabel) {
                closeListbox();
                return;
            }
            const emptyItem = document.createElement('li');
            emptyItem.setAttribute('role', 'presentation');
            emptyItem.className = 'px-4 py-3 text-xs text-slate-600 select-none';
            emptyItem.textContent = emptyLabel;
            listbox.appendChild(emptyItem);
            openListbox();
            return;
        }

        matches.forEach((label, idx) => {
            const option = document.createElement('li');
            option.id = `${listboxId}-option-${idx}`;
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', 'false');
            option.className = 'flex items-start gap-2.5 px-4 py-2.5 text-xs sm:text-sm text-slate-700 hover:bg-slate-50 cursor-pointer transition-colors';

            const icon = document.createElement('span');
            icon.className = 'material-symbols-outlined text-[18px] text-[#bb0112] shrink-0 mt-0.5';
            icon.setAttribute('aria-hidden', 'true');
            icon.textContent = 'location_on';

            const text = document.createElement('span');
            text.className = 'leading-snug';
            text.textContent = label;

            option.appendChild(icon);
            option.appendChild(text);

            option.addEventListener('mousedown', (e) => {
                e.preventDefault();
                selectOption(label);
            });

            listbox.appendChild(option);
        });

        openListbox();
    };

    const runSearch = async () => {
        const rawQuery = input.value.trim();
        if (rawQuery.length < MIN_CHARS) {
            closeListbox();
            return;
        }

        const tokens = rawQuery
            .toLowerCase()
            .split(/[\s,]+/)
            .filter(Boolean);

        if (tokens.length === 0) {
            closeListbox();
            return;
        }

        const list = await loadDataset();
        if (input.value.trim() !== rawQuery) return;
        if (list.length === 0) {
            closeListbox();
            return;
        }

        const matches = list
            .filter((entry) => {
                const normalized = entry.toLowerCase();
                return tokens.every((token) => normalized.includes(token));
            })
            .slice(0, MAX_RESULTS);

        renderMatches(matches);
    };

    input.addEventListener('focus', () => {
        loadDataset();
    });

    input.addEventListener('input', () => {
        loadDataset();
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(runSearch, DEBOUNCE_MS);
    });

    input.addEventListener('keydown', (e) => {
        if (!isOpen) {
            if (e.key === 'ArrowDown' && input.value.trim().length >= MIN_CHARS) {
                runSearch();
            }
            return;
        }

        if (e.key === 'Escape') {
            closeListbox();
            return;
        }

        if (e.key === 'ArrowDown') {
            if (currentMatches.length === 0) return;
            e.preventDefault();
            activeIndex = (activeIndex + 1) % currentMatches.length;
            updateActiveOption();
            return;
        }

        if (e.key === 'ArrowUp') {
            if (currentMatches.length === 0) return;
            e.preventDefault();
            activeIndex = activeIndex <= 0 ? currentMatches.length - 1 : activeIndex - 1;
            updateActiveOption();
            return;
        }

        if (e.key === 'Enter' && activeIndex >= 0 && currentMatches[activeIndex]) {
            e.preventDefault();
            selectOption(currentMatches[activeIndex]);
        }
    });

    input.addEventListener('blur', () => {
        closeListbox();
    });

    document.addEventListener('click', (e) => {
        if (wrapper && !wrapper.contains(e.target)) {
            closeListbox();
        }
    });
});