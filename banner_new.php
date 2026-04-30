<?php
// banner_new.php — same as banner.php but kept for compatibility; uses image
if (!function_exists('escapeHTML')) {
    function escapeHTML($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}
?>
<style>
    .banner { background: linear-gradient(135deg,#1e40af 0%,#3b82f6 100%); color:#fff; padding:.5rem 1rem; display:flex; gap:1rem; align-items:center; flex-wrap:wrap; box-shadow:0 4px 6px rgba(0,0,0,0.06); }
    .banner img { height:48px; width:auto; object-fit:contain; border-radius:6px; box-shadow:0 2px 4px rgba(0,0,0,0.08); }
    .banner-title { display:flex; align-items:center; gap:.75rem; }
    .banner h1 { margin:0; font-size:20px; font-weight:700; }
    .banner-controls { margin-left:auto; display:flex; gap:.75rem; align-items:center; }
    .dark-mode-toggle { background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.22); color:#fff; padding:.4rem .8rem; border-radius:6px; cursor:pointer; }
    .user-info { font-size:13px; opacity:.95 }
    @media (max-width:640px){ .banner img{height:40px} .banner h1{font-size:16px} }
    .dark .banner { background: linear-gradient(135deg,#0f172a 0%,#1e293b 100%); }
</style>

<div class="banner">
    <div class="banner-title">
        <img src="images/Banner.png" alt="Graduation Clearance System" onerror="this.style.display='none'">
        <div><h1>Graduation Clearance System</h1></div>
    </div>
    <div class="banner-controls">
        <?php if (!empty($_SESSION['user'])): ?>
            <span class="user-info">Welcome, <strong><?= escapeHTML(ucfirst($_SESSION['user']['role'] ?? 'user')) ?></strong></span>
        <?php endif; ?>
        <button class="dark-mode-toggle" id="darkModeToggle"><span id="darkModeIcon">🌙 Dark</span></button>
    </div>
</div>

<script>
    const darkModeToggle = document.getElementById('darkModeToggle');
    const darkModeIcon = document.getElementById('darkModeIcon');
    if (localStorage.getItem('darkMode') === 'true') { document.documentElement.classList.add('dark'); if (darkModeIcon) darkModeIcon.textContent='☀️ Light'; }
    if (darkModeToggle) { darkModeToggle.addEventListener('click', function(){ const isDark = document.documentElement.classList.toggle('dark'); localStorage.setItem('darkMode', isDark); if (darkModeIcon) darkModeIcon.textContent = isDark ? '☀️ Light' : '🌙 Dark'; }); }
</script>
