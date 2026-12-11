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

// Show only the crops that grow on the selected plot: <select data-crop-filter="#crop_id">
document.querySelectorAll('select[data-crop-filter]').forEach(function (plotSelect) {
    var cropSelect = document.querySelector(plotSelect.dataset.cropFilter);
    if (!cropSelect) { return; }

    function filterCrops() {
        Array.from(cropSelect.options).forEach(function (option) {
            var show = !option.dataset.plot || option.dataset.plot === plotSelect.value;
            option.hidden = !show;
            option.disabled = !show;
            if (!show && option.selected) { cropSelect.value = ''; }
        });
    }

    plotSelect.addEventListener('change', filterCrops);
    filterCrops();
});

// Copy a field's value: <button data-copy="#fieldId">
document.querySelectorAll('[data-copy]').forEach(function (button) {
    button.addEventListener('click', function () {
        var field = document.querySelector(button.dataset.copy);
        if (!field) { return; }
        field.select();
        if (navigator.clipboard) {
            navigator.clipboard.writeText(field.value);
        } else {
            document.execCommand('copy');
        }
        button.textContent = 'Copied';
    });
});
