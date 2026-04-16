// assets/js/app.js

// Sidebar toggle (mobile)
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar       = document.getElementById('sidebar');
if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('open');
    });
    document.addEventListener('click', e => {
        if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });
}

// Auto-dismiss alerts after 4s
document.querySelectorAll('.alert[data-auto-close]').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity .4s';
        el.style.opacity    = '0';
        setTimeout(() => el.remove(), 400);
    }, 4000);
});

// Confirm dialogs on delete buttons
document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', e => {
        if (!confirm(btn.dataset.confirm || 'Are you sure?')) {
            e.preventDefault();
        }
    });
});

// Character counter for textareas with data-maxlength
document.querySelectorAll('textarea[data-maxlength]').forEach(ta => {
    const max    = parseInt(ta.dataset.maxlength);
    const counter = document.createElement('small');
    counter.className = 'char-counter';
    ta.insertAdjacentElement('afterend', counter);
    const update = () => {
        const left = max - ta.value.length;
        counter.textContent = `${ta.value.length} / ${max}`;
        counter.style.color = left < 20 ? '#dc2626' : '#64748b';
    };
    ta.addEventListener('input', update);
    update();
});
