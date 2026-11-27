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
