// Disable a form's submit button after the first submit to prevent double posts.
document.querySelectorAll('form[data-once]').forEach(function (form) {
    form.addEventListener('submit', function () {
        form.querySelectorAll('button[type="submit"]').forEach(function (btn) {
            btn.disabled = true;
        });
    });
});

// Confirm destructive actions: <form data-confirm="Delete this plot?">
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
