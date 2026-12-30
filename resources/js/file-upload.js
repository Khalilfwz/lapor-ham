document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('evidence');
    const preview = document.getElementById('evidence-filename');

    if (!input || !preview) {
        return;
    }

    const MAX_BYTES = 2 * 1024 * 1024;
    const defaultLabel = preview.dataset.defaultLabel || preview.textContent;
    const selectedTemplate = preview.dataset.selectedLabel || 'Berkas terpilih: :name (:size)';
    const tooLargeTemplate = preview.dataset.tooLargeLabel || 'Ukuran berkas melebihi batas 2 MB (:size).';

    const formatBytes = (bytes) => {
        if (bytes < 1024) {
            return `${bytes} B`;
        }
        if (bytes < 1024 * 1024) {
            return `${(bytes / 1024).toFixed(1)} KB`;
        }
        return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
    };

    input.addEventListener('change', () => {
        preview.classList.remove('text-[#0F172A]', 'text-[#B91C1C]', 'font-semibold');
        preview.classList.add('text-slate-600');

        if (!input.files || input.files.length === 0) {
            preview.textContent = defaultLabel;
            return;
        }

        const file = input.files[0];
        const formattedSize = formatBytes(file.size);

        if (file.size > MAX_BYTES) {
            preview.textContent = tooLargeTemplate.replace(':size', formattedSize);
            preview.classList.remove('text-slate-600');
            preview.classList.add('text-[#B91C1C]', 'font-semibold');
            return;
        }

        preview.textContent = selectedTemplate
            .replace(':name', file.name)
            .replace(':size', formattedSize);
        preview.classList.remove('text-slate-600');
        preview.classList.add('text-[#0F172A]', 'font-semibold');
    });
});