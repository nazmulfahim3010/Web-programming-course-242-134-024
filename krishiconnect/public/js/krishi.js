// KrishiConnect client-side enhancements. All checks are repeated on the server.
document.addEventListener('DOMContentLoaded', () => {
    // Confirmation prompts: <form data-confirm="Are you sure?">
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    // Prevent double submission
    document.querySelectorAll('form[data-once]').forEach((form) => {
        form.addEventListener('submit', () => {
            form.querySelectorAll('button[type=submit]').forEach((b) => { b.disabled = true; });
        });
    });
});

// Dependent division -> district dropdowns: <select data-district-target="#district">
document.addEventListener('DOMContentLoaded', () => {
    const divisions = window.KC_DIVISIONS || {};
    document.querySelectorAll('select[data-district-target]').forEach((divSelect) => {
        const target = document.querySelector(divSelect.dataset.districtTarget);
        if (!target) return;
        const fill = () => {
            const wanted = target.dataset.selected || '';
            target.innerHTML = '<option value="">Select district</option>';
            (divisions[divSelect.value] || []).forEach((d) => {
                const opt = new Option(d, d, false, d === wanted);
                target.add(opt);
            });
            target.dataset.selected = '';
        };
        divSelect.addEventListener('change', fill);
        fill();
    });
});
