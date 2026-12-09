<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../auth.php';

$page_title = 'Menu Management';

// Handle add/edit/delete
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = $_POST['category'] ?? 'Main Course';
        $price = (float) ($_POST['price'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);

        if (empty($name) || $price <= 0) {
            $errors[] = 'Name and price are required.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO menu_items (name, description, category, price, stock, is_available) VALUES (?, ?, ?, ?, ?, 1)");
            mysqli_stmt_bind_param($stmt, 'ssssdi', $name, $description, $category, $price, $stock);
            mysqli_stmt_execute($stmt);
            $message = 'Menu item added successfully.';
        }
    }

    if ($action === 'delete' && !empty($_POST['item_id'])) {
        $item_id = (int) $_POST['item_id'];
        $stmt = mysqli_prepare($conn, "DELETE FROM menu_items WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $item_id);
        mysqli_stmt_execute($stmt);
        $message = 'Item removed.';
    }
}

// Get all menu items
$result = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY category, name");
$menu_items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $menu_items[] = $row;
}

// Get unique categories for the form
$categories = ['Starters', 'Main Course', 'Beverages', 'Desserts'];

require_once '../admin_header.php';
?>

<div class="admin-page-header">
    <h1>Menu Management</h1>
    <p>Add, edit, or remove dishes from the menu</p>
</div>

<?php if ($message): ?>
    <div class="admin-card"><?= e($message) ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="admin-card" style="background: #fef2f2;">
        <?php foreach ($errors as $err): ?>
            <p style="color: #dc2626;"><?= e($err) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="admin-grid-2">
    <div class="admin-card">
        <h2>Add New Item</h2>
        <form method="post" class="add-item-form">
            <input type="hidden" name="action" value="add">
            <label>
                <span>Name</span>
                <input type="text" name="name" required placeholder="e.g. Butter Chicken">
            </label>
            <label>
                <span>Description</span>
                <textarea name="description" placeholder="Short description..."></textarea>
            </label>
            <label>
                <span>Category</span>
                <select name="category">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                    <?php endforeach; ?>
                    <option value="Other">Other...</option>
                </select>
            </label>
            <label>
                <span>Price (₹)</span>
                <input type="number" name="price" step="0.01" min="0" required placeholder="250">
            </label>
            <label>
                <span>Stock</span>
                <input type="number" name="stock" min="0" value="10">
            </label>
            <button type="submit" class="btn-primary">Add Item</button>
        </form>
    </div>

    <div class="admin-card">
        <h2>Current Menu (<?= count($menu_items) ?> items)</h2>
        <?php if (!empty($menu_items)): ?>
            <?php $current_cat = ''; ?>
            <?php foreach ($menu_items as $item): ?>
                <?php if ($item['category'] !== $current_cat): ?>
                    <?php if ($current_cat !== ''): ?></li>
                    <?php endif; ?>
                    <li class="menu-category">
                        <strong><?= e($item['category']) ?></strong>
                        <ul class="menu-items">
                <?php $current_cat = $item['category']; ?>
                <?php endif; ?>
                <li class="menu-item">
                    <span class="menu-item-name"><?= e($item['name']) ?></span>
                    <span class="menu-item-price"><?= money($item['price']) ?></span>
                    <span class="menu-item-stock <?= $item['stock'] <= 3 ? 'low-stock' : '' ?>"><?= $item['stock'] ?> in stock</span>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                        <button type="submit" class="small-btn" onclick="return confirm('Delete this item?')">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
            </ul></li>
        <?php endif; ?>
    </div>
</div>

<style>
.add-item-form label { display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1rem; }
.add-item-form span { font-size: 0.9rem; color: #6b7280; }
.add-item-form input, .add-item-form textarea, .add-item-form select {
    padding: 0.75rem;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-size: 1rem;
}
.menu-category { list-style: none; margin-bottom: 1.5rem; }
.menu-category strong { font-size: 1rem; color: #111827; }
.menu-items { list-style: none; padding-left: 0; }
.menu-item { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #f3f4f6; }
.menu-item-name { font-weight: 500; }
.menu-item-price { color: #6b7280; }
.menu-item-stock { font-size: 0.85rem; }
.low-stock { color: #dc2626; font-weight: 500; }
.small-btn {
    background: none;
    border: none;
    color: #6b7280;
    font-size: 0.85rem;
    cursor: pointer;
    padding: 0;
}
.small-btn:hover { color: #dc2626; }
</style>

<?php require '../admin_footer.php'; ?>