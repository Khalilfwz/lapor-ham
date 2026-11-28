document.addEventListener('DOMContentLoaded', () => {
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

    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const progressBar = document.getElementById('password-progress-bar');
    const charCounter = document.getElementById('password-char-counter');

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
        if (!passwordInput || !confirmInput) return;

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

    if (passwordInput && confirmInput) {
        passwordInput.addEventListener('input', evaluatePassword);
        confirmInput.addEventListener('input', evaluatePassword);
        evaluatePassword();
    }
});