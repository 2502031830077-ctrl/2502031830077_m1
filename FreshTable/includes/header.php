<?php
/**
 * FreshTable — customer-facing header
 * Expects config.php + functions.php already included by the caller.
 */
$cart_count = cart_item_count();
$page_title = $page_title ?? 'FreshTable';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) . ' — FreshTable' ?></title>
    <meta name="description" content="FreshTable — browse the menu, order from your table, and track it through the kitchen.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%230F1419'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' font-family='monospace' font-weight='700' font-size='26' fill='%23E8A33D'%3EFT%3C/text%3E%3C/svg%3E">
</head>
<body>

<header class="site-nav">
    <div class="site-nav-inner">
        <a href="index.php" class="logo">Fresh<span class="logo-accent">Table</span></a>
        <nav class="site-links">
            <a href="index.php" class="<?= (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'is-active' : '' ?>">Menu</a>
            <a href="cart.php" class="<?= (basename($_SERVER['PHP_SELF']) === 'cart.php') ? 'is-active' : '' ?>"><?= $cart_count > 0 ? 'Cart <span class="cart-count">(' . $cart_count . ')</span>' : 'Cart' ?></a>
            <?php if (is_admin_logged_in()): ?>
                <a href="admin/dashboard.php" class="<?= strpos($_SERVER['PHP_SELF'], 'admin') !== false ? 'is-active' : '' ?>">Dashboard</a>
            <?php endif; ?>
            <a href="about.php" class="<?= (basename($_SERVER['PHP_SELF']) === 'about.php') ? 'is-active' : '' ?>">About</a>
            <a href="contact.php" class="<?= (basename($_SERVER['PHP_SELF']) === 'contact.php') ? 'is-active' : '' ?>">Contact</a>
        </nav>
        <?php if ($cart_count > 0): ?>
        <a href="cart.php" class="cart-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <span><?= $cart_count ?></span>
        </a>
        <?php endif; ?>
    </div>
</header>