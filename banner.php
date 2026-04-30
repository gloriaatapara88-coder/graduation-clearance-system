<?php
// banner.php — reusable banner with dark mode support and image
if (!function_exists('escapeHTML')) {
    function escapeHTML($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}
?>
<link rel="stylesheet" href="assets/css/main.css">
<style>
    .banner {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        color: white;
        padding: 0.75rem 1rem;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.06);
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
        width: 100%;
        flex: 0 0 100%; /* force banner to occupy full row when parent is row-flex */
        justify-content: center; /* center banner content */
    }

    .banner img {
        height: 56px;
        width: auto;
        object-fit: contain;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    }

    .banner-title {
        display: flex;
        align-items: center;
        gap: .75rem;
        justify-content: center;
    }

    .banner h1 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        letter-spacing: -0.3px;
        text-align: center;
    }

    .banner-controls {
        margin-left: 0;
        display: flex;
        gap: 0.75rem;
        align-items: center;
        justify-content: center;
        width: 100%;
        margin-top: 0.4rem;
    }

    .dark-mode-toggle {
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        transition: background .2s ease, transform .08s ease;
    }

    .dark-mode-toggle:active { transform: scale(.98); }

    .user-info { font-size: 13px; opacity: 0.95; }

    @media (max-width: 640px) {
        .banner { padding: 0.5rem; }
        .banner h1 { font-size: 16px }
        .banner img { height: 40px; }
        .banner-controls { margin-top: .5rem }
    }

    .dark .banner { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }
</style>

<div class="banner">
    <div class="banner-title">
        <img src="https://fiesta-hover-19395808.figma.site/_components/v2/638d47e0b7b5cee8b3aa386c21f4adaaa043f2a8/Banner-1.ca66c92f.png" alt="Graduation Clearance System" onerror="this.onerror=null;this.src='images/Banner.png'">
        <div>
            <h1>Graduation Clearance System</h1>
        </div>
    </div>

    <div class="banner-controls">
        <?php if (!empty($_SESSION['user'])): ?>
            <span class="user-info">Welcome, <strong><?= escapeHTML(ucfirst($_SESSION['user']['role'] ?? 'user')) ?></strong></span>
        <?php endif; ?>

        <button class="dark-mode-toggle" id="darkModeToggle">
            <span id="darkModeIcon">🌙 Dark</span>
        </button>
    </div>
</div>

<script>
    const darkModeToggle = document.getElementById('darkModeToggle');
    const darkModeIcon = document.getElementById('darkModeIcon');

    if (localStorage.getItem('darkMode') === 'true') {
        document.documentElement.classList.add('dark');
        if (darkModeIcon) darkModeIcon.textContent = '☀️ Light';
    }

    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', isDark);
            if (darkModeIcon) darkModeIcon.textContent = isDark ? '☀️ Light' : '🌙 Dark';
        });
    }
</script>
