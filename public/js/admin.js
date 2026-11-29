function toggleNav() {
    document.getElementById('mainNav').classList.toggle('open');
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}

// Auto-hide alerts after 4 seconds
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => el.style.display = 'none', 4000);
});

// Delete confirmation
document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
        if (!confirm(form.dataset.confirm || 'Yakin hapus data ini?')) e.preventDefault();
    });
});
