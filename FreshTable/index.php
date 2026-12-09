<?php
require_once 'config.php';
require_once 'includes/functions.php';

$page_title = 'Menu';

// Filter by category if specified
$category = $_GET['category'] ?? '';
$where = $category ? "WHERE category = '$category'" : "";

$result = mysqli_query($conn, "SELECT * FROM menu_items $where ORDER BY name ASC");

require 'includes/header.php';
?>

<main class="page">
    <p class="eyebrow">// index.php</p>
    <h1 class="page-title">Today's Menu</h1>

    <nav class="cat-tabs">
        <a href="index.php" class="cat-tab <?= $category === '' ? 'is-active' : '' ?>">All Items</a>
        <a href="index.php?category=Starters" class="cat-tab <?= $category === 'Starters' ? 'is-active' : '' ?>">Starters</a>
        <a href="index.php?category=Main Course" class="cat-tab <?= $category === 'Main Course' ? 'is-active' : '' ?>">Main Course</a>
        <a href="index.php?category=Beverages" class="cat-tab <?= $category === 'Beverages' ? 'is-active' : '' ?>">Beverages</a>
        <a href="index.php?category=Desserts" class="cat-tab <?= $category === 'Desserts' ? 'is-active' : '' ?>">Desserts</a>
    </nav>

    <?php if (mysqli_num_rows($result) === 0): ?>
        <div class="empty-note">
            <p>No menu items available at the moment.</p>
        </div>
    <?php else: ?>
        <div class="menu-grid">
            <?php while ($item = mysqli_fetch_assoc($result)): ?>
                <div class="dish-card">
                    <div class="dish-top">
                        <h3><?= e($item['name']) ?></h3>
                        <span class="dish-price"><?= money($item['price']) ?></span>
                    </div>
                    <?php if ($item['description']): ?>
                        <p class="dish-desc"><?= e($item['description']) ?></p>
                    <?php endif; ?>
                    <div class="dish-bottom">
                        <?php if ($item['is_available']): ?>
                            <?php if ($item['stock'] <= 3): ?>
                                <span class="dish-tag">Only <?= (int) $item['stock'] ?> left!</span>
                            <?php endif; ?>
                            <form class="add-form" method="post" action="cart.php">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" class="add-btn" <?= $item['stock'] <= 0 ? 'disabled' : '' ?>>
                                    <?= $item['stock'] <= 0 ? 'Out of Stock' : 'Add to Cart' ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="add-btn" disabled style="background: #cbd5e1;">Unavailable</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</main>

<?php require 'includes/footer.php'; ?>
<style>
.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.5rem;
}

.dish-card {
    background: var(--surface);
    border-radius: 12px;
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.dish-card:hover { transform: translateY(-4px); }

.dish-top { display: flex; justify-content: space-between; align-items: baseline; }
.dish-top h3 { font-size: 1.1rem; margin-bottom: 0.5rem; }
.dish-price { color: var(--accent); font-weight: 600; }
.dish-desc { color: var(--text-dim); font-size: 0.95rem; }
.dish-bottom { display: flex; gap: 0.5rem; align-items: center; justify-content: space-between; }
.dish-tag { font-size: 0.75rem; padding: 0.25rem 0.75rem; background: var(--bg-soft); border-radius: 999px; font-family: 'JetBrains Mono', monospace; }

.add-form .add-btn {
    width: 100%;
    padding: 0.75rem;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s;
}
.add-form .add-btn:hover { background: #5a52e6; }
.add-form .add-btn:disabled { background: #cbd5e1; cursor: not-allowed; }

.is-unavailable .add-btn { background: #cbd5e1 !important; }
</style>