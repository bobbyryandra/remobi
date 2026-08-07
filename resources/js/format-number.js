// Register format-number directive globally before Alpine starts
// This ensures existing DOM elements get the directive on initial scan
if (typeof Alpine !== 'undefined') {
    Alpine.directive('format-number', (el, { expression }) => {
        const formatOn = expression || 'blur';
        const format = (e) => {
            const raw = e.target.value.replace(/[^0-9]/g, '');
            if (!raw) return;
            const formatted = new Intl.NumberFormat('id-ID').format(raw);
            e.target.value = formatted;
        };
        el.addEventListener(formatOn === 'blur' ? 'blur' : 'input', format);
    });
}
