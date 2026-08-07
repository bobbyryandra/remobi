// Custom directives for Remobi
// Import this BEFORE vireo.js to ensure directives are registered before Alpine.start()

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
