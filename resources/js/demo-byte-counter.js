document.addEventListener('DOMContentLoaded', () => {
    const fields = document.querySelectorAll('[data-byte-limit][data-byte-counter-target]');
    if (fields.length === 0 || typeof TextEncoder === 'undefined') {
        return;
    }

    const encoder = new TextEncoder();

    const updateCounter = (field) => {
        const limit = Number.parseInt(field.dataset.byteLimit || '0', 10);
        const counterId = field.dataset.byteCounterTarget || '';
        const counterEl = counterId ? document.getElementById(counterId) : null;

        if (!counterEl || Number.isNaN(limit) || limit <= 0) {
            return;
        }

        const used = encoder.encode(field.value || '').length;
        counterEl.textContent = `${used} / ${limit} B`;

        counterEl.classList.remove('text-slate-600', 'text-amber-700', 'text-[#bb0112]', 'font-semibold');

        if (used > limit) {
            counterEl.classList.add('text-[#bb0112]', 'font-semibold');
        } else if (used >= Math.floor(limit * 0.85)) {
            counterEl.classList.add('text-amber-700', 'font-semibold');
        } else {
            counterEl.classList.add('text-slate-600');
        }
    };

    fields.forEach((field) => {
        field.addEventListener('input', () => updateCounter(field));
        updateCounter(field);
    });
});