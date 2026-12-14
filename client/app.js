(() => {
    'use strict';

    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            const submit = form.querySelector('button[type="submit"]');
            if (!submit || submit.disabled) return;

            submit.disabled = true;
            submit.setAttribute('aria-busy', 'true');
            submit.dataset.originalLabel = submit.textContent.trim();
            submit.textContent = submit.dataset.loadingLabel || 'Memproses...';
        });
    });
})();
