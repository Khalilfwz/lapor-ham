document.addEventListener('DOMContentLoaded', () => {
  // 1. Centered Top Floating Toast (Slide-Down & Auto-Dismiss)
  const toasts = document.querySelectorAll('[data-toast]');
  toasts.forEach((toast, idx) => {
    setTimeout(() => {
      toast.classList.remove('-translate-y-6', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');
    }, 60 + idx * 120);

    let dismissed = false;
    const dismissToast = () => {
      if (dismissed) return;
      dismissed = true;
      toast.classList.remove('translate-y-0', 'opacity-100');
      toast.classList.add('-translate-y-6', 'opacity-0');
      setTimeout(() => toast.remove(), 300);
    };

    const closeBtn = toast.querySelector('[data-toast-close]');
    if (closeBtn) closeBtn.addEventListener('click', dismissToast);
    setTimeout(dismissToast, 4500 + idx * 500);
  });

  // 2. Public/Warga Right Slide-Over Drawer
  const drawerBtn = document.getElementById('mobile-menu-toggle');
  const drawerCloseBtn = document.getElementById('mobile-drawer-close');
  const drawer = document.getElementById('mobile-nav-drawer');
  const backdrop = document.getElementById('mobile-nav-backdrop');
  const bar1 = document.getElementById('ham-bar-1');
  const bar2 = document.getElementById('ham-bar-2');
  const bar3 = document.getElementById('ham-bar-3');

  const setDrawer = (open) => {
    if (!drawerBtn || !drawer || !backdrop) return;
    drawerBtn.setAttribute('aria-expanded', String(open));
    if (open) {
      backdrop.classList.remove('hidden');
      requestAnimationFrame(() => {
        backdrop.classList.remove('opacity-0');
        backdrop.classList.add('opacity-100');
        drawer.classList.remove('translate-x-full');
        drawer.classList.add('translate-x-0');
      });
      document.body.classList.add('overflow-hidden');
    } else {
      backdrop.classList.remove('opacity-100');
      backdrop.classList.add('opacity-0');
      drawer.classList.remove('translate-x-0');
      drawer.classList.add('translate-x-full');
      document.body.classList.remove('overflow-hidden');
      setTimeout(() => backdrop.classList.add('hidden'), 300);
    }

    if (bar1 && bar2 && bar3) {
      bar1.classList.toggle('translate-y-2', open);
      bar1.classList.toggle('rotate-45', open);
      bar2.classList.toggle('opacity-0', open);
      bar3.classList.toggle('-translate-y-2', open);
      bar3.classList.toggle('-rotate-45', open);
    }
  };

  if (drawerBtn && drawer && backdrop) {
    drawerBtn.addEventListener('click', () => {
      setDrawer(drawer.classList.contains('translate-x-full'));
    });
    if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', () => setDrawer(false));
    backdrop.addEventListener('click', () => setDrawer(false));
    drawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setDrawer(false));
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !drawer.classList.contains('translate-x-full')) {
        setDrawer(false);
      }
    });
  }

  // 3. Active Navigation Sync (Desktop & Mobile Drawer Sections)
  const sections = ['beranda', 'alur-pengaduan', 'pilar-asta-cipta'];
  const hasHomeSections = Boolean(document.getElementById('alur-pengaduan') || document.getElementById('pilar-asta-cipta'));

  const setActiveNavSection = (activeId) => {
    if (!hasHomeSections || !sections.includes(activeId)) return;

    document.querySelectorAll('#mobile-nav-drawer [data-mobile-nav-target]').forEach((el) => {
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

    document.querySelectorAll('[data-nav-target]').forEach((el) => {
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
  };

  const detectSectionFromScroll = () => {
    if (!hasHomeSections) return;
    let current = 'beranda';
    for (const id of sections) {
      const sec = document.getElementById(id);
      if (sec && sec.getBoundingClientRect().top <= 180) {
        current = id;
      }
    }
    setActiveNavSection(current);
  };

  if (hasHomeSections) {
    const initialHash = window.location.hash.replace('#', '');
    if (sections.includes(initialHash)) {
      setActiveNavSection(initialHash);
    } else {
      detectSectionFromScroll();
    }

    window.addEventListener('hashchange', () => {
      const h = window.location.hash.replace('#', '');
      if (sections.includes(h)) setActiveNavSection(h);
    });

    document.querySelectorAll('[data-mobile-nav-target], [data-nav-target]').forEach((link) => {
      link.addEventListener('click', () => {
        const target = link.dataset.mobileNavTarget || link.dataset.navTarget;
        if (target) setActiveNavSection(target);
      });
    });

    let ticking = false;
    window.addEventListener('scroll', () => {
      if (!ticking) {
        requestAnimationFrame(() => {
          detectSectionFromScroll();
          ticking = false;
        });
        ticking = true;
      }
    }, { passive: true });
  }
});
