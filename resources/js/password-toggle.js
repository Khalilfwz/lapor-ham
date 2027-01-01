const initPasswordToggle = () => {
    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element)) {
            return;
        }

        const btn = target.closest('[data-password-toggle]');
        if (!btn) {
            return;
        }

        const inputId = btn.dataset.passwordToggle;
        const input = inputId ? document.getElementById(inputId) : null;
        const icon = btn.querySelector('.material-symbols-outlined');

        if (!input || !icon) {
            return;
        }

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.textContent = isHidden ? 'visibility_off' : 'visibility';
        btn.setAttribute('aria-pressed', String(isHidden));

        const nextLabel = isHidden
            ? btn.dataset.labelHide || 'Hide password'
            : btn.dataset.labelShow || 'Show password';

        btn.setAttribute('aria-label', nextLabel);
    });
};

initPasswordToggle();