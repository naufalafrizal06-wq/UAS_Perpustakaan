// Perbaikan ARIA untuk modal
document.addEventListener('hidden.bs.modal', function (event) {
    const modal = event.target;
    modal.setAttribute('aria-hidden', 'true');
    modal.style.display = 'none';
    // Pindahkan fokus ke elemen yang aman
    document.body.focus();
});

document.addEventListener('shown.bs.modal', function (event) {
    const modal = event.target;
    modal.removeAttribute('aria-hidden');
    modal.style.display = 'block';
});