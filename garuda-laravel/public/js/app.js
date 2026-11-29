document.addEventListener('submit', function (event) {
    const form = event.target;

    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault(); // batal kirim kalau user klik "Cancel"
    }
});