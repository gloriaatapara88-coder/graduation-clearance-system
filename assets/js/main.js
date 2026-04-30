document.addEventListener('DOMContentLoaded', function () {
    // Ensure dark mode state is consistent across pages
    if (localStorage.getItem('darkMode') === 'true') {
        document.documentElement.classList.add('dark');
    }

    const toggle = document.getElementById('darkModeToggle');
    const icon = document.getElementById('darkModeIcon');
    if (toggle) {
        toggle.addEventListener('click', function () {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', isDark);
            if (icon) icon.textContent = isDark ? '☀️ Light' : '🌙 Dark';
        });
    }
});

// small helper to show toast messages
function showToast(message, type = 'info', timeout = 3500) {
    const el = document.createElement('div');
    el.className = 'card';
    el.style.position = 'fixed';
    el.style.right = '1rem';
    el.style.bottom = '1rem';
    el.style.zIndex = 9999;
    el.textContent = message;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), timeout);
}
