const initScrollSpy = () => {
    const sections = ['beranda', 'alur-pengaduan', 'pilar-asta-cipta'];
    const workflowEl = document.getElementById('alur-pengaduan');
    const pillarsEl = document.getElementById('pilar-asta-cipta');

    if (!workflowEl && !pillarsEl) {
        return;
    }

    const header = document.getElementById('main-navbar');
    const desktopLinks = document.querySelectorAll('[data-nav-target]');
    const mobileLinks = document.querySelectorAll('#mobile-nav-drawer [data-mobile-nav-target]');

    const setActiveNavSection = (activeId) => {
        if (!sections.includes(activeId)) {
            return;
        }

        desktopLinks.forEach((el) => {
            const isActive = el.dataset.navTarget === activeId;
            el.classList.toggle('text-[#bb0112]', isActive);
            el.classList.toggle('font-semibold', isActive);
            el.classList.toggle('font-medium', !isActive);
            el.classList.toggle('text-slate-600', !isActive);
            el.classList.toggle('hover:text-[#131b2e]', !isActive);

            const indicator = el.querySelector('.nav-indicator');
            if (indicator) {
                indicator.classList.toggle('w-6', isActive);
                indicator.classList.toggle('opacity-100', isActive);
                indicator.classList.toggle('w-0', !isActive);
                indicator.classList.toggle('opacity-0', !isActive);
            }
        });

        mobileLinks.forEach((el) => {
            const isActive = el.dataset.mobileNavTarget === activeId;
            el.classList.toggle('bg-red-50', isActive);
            el.classList.toggle('text-[#bb0112]', isActive);
            el.classList.toggle('font-semibold', isActive);
            el.classList.toggle('border', isActive);
            el.classList.toggle('border-red-100', isActive);
            el.classList.toggle('font-medium', !isActive);
            el.classList.toggle('text-slate-700', !isActive);
            el.classList.toggle('hover:bg-slate-100', !isActive);
        });
    };

    const detectActiveSection = () => {
        if (window.scrollY <= 80) {
            setActiveNavSection('beranda');
            return;
        }

        // Automatically activate last section when reaching bottom of page
        // even if #pilar-asta-cipta is shorter than viewport height.
        const reachedBottom =
            window.innerHeight + Math.ceil(window.scrollY) >=
            document.documentElement.scrollHeight - 40;

        if (reachedBottom && pillarsEl) {
            setActiveNavSection('pilar-asta-cipta');
            return;
        }

        const headerHeight = header ? header.offsetHeight : 72;
        const threshold = headerHeight + 80;
        let current = 'beranda';

        sections.forEach((id) => {
            const section = document.getElementById(id);
            if (section && section.getBoundingClientRect().top <= threshold) {
                current = id;
            }
        });

        setActiveNavSection(current);
    };

    const initialHash = window.location.hash.replace('#', '');
    if (sections.includes(initialHash)) {
        setActiveNavSection(initialHash);
    } else {
        detectActiveSection();
    }

    window.addEventListener('hashchange', () => {
        const hash = window.location.hash.replace('#', '');
        if (sections.includes(hash)) {
            setActiveNavSection(hash);
        }
    });

    document.querySelectorAll('[data-nav-target], [data-mobile-nav-target]').forEach((link) => {
        link.addEventListener('click', () => {
            const target = link.dataset.navTarget || link.dataset.mobileNavTarget;
            if (target) {
                setActiveNavSection(target);
            }
        });
    });

    let ticking = false;
    const scheduleDetect = () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                detectActiveSection();
                ticking = false;
            });
            ticking = true;
        }
    };

    window.addEventListener('scroll', scheduleDetect, { passive: true });
    window.addEventListener('resize', scheduleDetect, { passive: true });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScrollSpy);
} else {
    initScrollSpy();
}