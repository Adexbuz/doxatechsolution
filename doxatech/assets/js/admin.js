// ── Sidebar toggle with overlay ───────────────────────────────────────────────
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sidebar-overlay');
const toggleBtns = document.querySelectorAll('.sidebar-toggle');

function openSidebar()  { sidebar?.classList.add('open');  overlay?.classList.add('open'); }
function closeSidebar() { sidebar?.classList.remove('open'); overlay?.classList.remove('open'); }

toggleBtns.forEach(btn => btn.addEventListener('click', () => {
    sidebar?.classList.contains('open') ? closeSidebar() : openSidebar();
}));
overlay?.addEventListener('click', closeSidebar);

// Close sidebar on nav link click (mobile)
sidebar?.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', () => {
        if (window.innerWidth < 900) closeSidebar();
    });
});

// ── Confirm delete modal ──────────────────────────────────────────────────────
function confirmDelete(url, label) {
    const modal = document.getElementById('confirm-modal');
    if (!modal) return;
    modal.querySelector('.confirm-label').textContent = label || 'this item';
    modal.querySelector('.confirm-yes').onclick = () => { window.location.href = url; };
    modal.classList.add('open');
}
document.addEventListener('click', e => {
    if (e.target.classList.contains('confirm-no') || e.target.id === 'confirm-modal') {
        document.getElementById('confirm-modal')?.classList.remove('open');
    }
});

// ── Image file preview ────────────────────────────────────────────────────────
document.querySelectorAll('input[type=file][data-preview]').forEach(input => {
    input.addEventListener('change', () => {
        const preview = document.getElementById(input.dataset.preview);
        if (!preview || !input.files[0]) return;
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';
    });
});

// ── Auto-dismiss alerts ───────────────────────────────────────────────────────
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);

// ── Slug auto-generate ────────────────────────────────────────────────────────
const titleInput = document.getElementById('title');
const slugInput  = document.getElementById('slug');
const slugPreview = document.getElementById('slug-preview');
if (titleInput && slugInput) {
    titleInput.addEventListener('input', () => {
        if (!slugInput.dataset.manual) {
            const val = titleInput.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
            slugInput.value = val;
            if (slugPreview) slugPreview.textContent = val;
        }
    });
    slugInput.addEventListener('input', () => {
        slugInput.dataset.manual = '1';
        if (slugPreview) slugPreview.textContent = slugInput.value;
    });
}
