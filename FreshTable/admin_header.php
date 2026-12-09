<?php
/**
 * FreshTable — admin header
 * Expects config.php, functions.php, and auth.php already required
 * by the caller, plus $page_title set.
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' — FreshTable Admin' : 'FreshTable Admin' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .admin-shell { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 200px; background: #111827; color: #e5e7eb; padding: 1.5rem 0; }
        .admin-logo { font-size: 1.5rem; font-weight: 800; padding: 0 1.5rem; margin-bottom: 2rem; }
        .admin-logo .logo-accent { color: #6366f1; }
        .admin-nav a { display: block; padding: 0.75rem 1.5rem; color: #9ca3af; text-decoration: none; transition: background 0.2s; }
        .admin-nav a:hover { background: #1f2937; color: #e5e7eb; }
        .admin-nav a.is-active { background: #1f2937; color: #6366f1; font-weight: 600; }
        .admin-sidebar-foot { position: fixed; bottom: 0; width: 200px; padding: 1rem; font-size: 0.85rem; }
        .admin-main { flex: 1; background: #f9fafb; padding: 2rem; overflow-y: auto; }
        @media (max-width: 768px) { .admin-shell { flex-direction: column; } .admin-sidebar { width: 100%; display: flex; } }
    </style>
</head>
<body class="admin-body">

<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-logo">Fresh<span class="logo-accent">Table</span></div>
        <nav class="admin-nav">
            <a href="dashboard.php" class="<?= $current_page === 'dashboard.php' ? 'is-active' : '' ?>">Dashboard</a>
            <a href="orders.php" class="<?= in_array($current_page, ['orders.php', 'order_view.php']) ? 'is-active' : '' ?>">Orders</a>
            <a href="menu.php" class="<?= $current_page === 'menu.php' ? 'is-active' : '' ?>">Menu</a>
            <a href="inventory.php" class="<?= $current_page === 'inventory.php' ? 'is-active' : '' ?>">Inventory</a>
        </nav>
        <div class="admin-sidebar-foot">
            <p>Signed in as <b><?= e($_SESSION['admin_username'] ?? 'admin') ?></b></p>
            <a href="logout.php" class="admin-logout" style="display: block; padding: 0.5rem 1.5rem;">Log out</a>
            <a href="../index.php" class="admin-view-site">View site ↗</a>
        </div>
    </aside>

    <main class="admin-main">
</body>
</html>