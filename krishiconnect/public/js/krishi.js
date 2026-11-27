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

// Live thumbnail preview for <input type="file" data-image-preview="#container" data-max-files="4">
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[data-image-preview]').forEach((input) => {
        const box = document.querySelector(input.dataset.imagePreview);
        const max = parseInt(input.dataset.maxFiles || '4', 10);
        input.addEventListener('change', () => {
            box.innerHTML = '';
            let files = Array.from(input.files);
            if (files.length > max) {
                alert('You can upload at most ' + max + ' images.');
                input.value = '';
                return;
            }
            files.forEach((file) => {
                if (!file.type.startsWith('image/')) return;
                if (file.size > 2 * 1024 * 1024) { alert(file.name + ' is larger than 2 MB.'); input.value = ''; box.innerHTML = ''; return; }
                const img = document.createElement('img');
                img.className = 'preview-thumb';
                img.src = URL.createObjectURL(file);
                img.onload = () => URL.revokeObjectURL(img.src);
                box.appendChild(img);
            });
        });
    });
});

// Catalogue filters: submit automatically when a <select data-autosubmit> changes
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('select[data-autosubmit]').forEach((el) => {
        el.addEventListener('change', () => el.form && el.form.submit());
    });
});
