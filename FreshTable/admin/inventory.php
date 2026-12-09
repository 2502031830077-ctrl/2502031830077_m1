<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../auth.php';

$page_title = 'Inventory';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_stock') {
        $item_id = (int) ($_POST['item_id'] ?? 0);
        $new_stock = (int) ($_POST['stock'] ?? 0);

        $stmt = mysqli_prepare($conn, "UPDATE menu_items SET stock = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ii', $new_stock, $item_id);
        mysqli_stmt_execute($stmt);
        $message = 'Stock updated successfully.';
    }

    if ($action === 'bulk_update') {
        $updates = $_POST['stock_updates'] ?? [];
        foreach ($updates as $item_id => $stock) {
            $item_id = (int) $item_id;
            $stock = max(0, (int) $stock);
            $stmt = mysqli_prepare($conn, "UPDATE menu_items SET stock = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'ii', $stock, $item_id);
            mysqli_stmt_execute($stmt);
        }
        $message = 'Inventory updated successfully.';
    }
}

$result = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY category, name");
$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

require_once '../admin_header.php';
?>

<div class="admin-page-header">
    <h1>Inventory Management</h1>
    <p>Monitor and update stock levels for all menu items</p>
</div>

<?php if ($message): ?>
    <div class="admin-card"><?= e($message) ?></div>
<?php endif; ?>

<div class="admin-card">
    <form method="post" class="inventory-form">
        <input type="hidden" name="action" value="bulk_update">
        <table class="inventory-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Current Stock</th>
                    <th>New Stock</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['name']) ?></td>
                        <td><?= e($item['category']) ?></td>
                        <td><?= (int) $item['stock'] ?></td>
                        <td>
                            <input type="number" name="stock_updates[<?= $item['id'] ?>]" value="<?= $item['stock'] ?>" min="0">
                        </td>
                        <td>
                            <?php if ($item['stock'] <= 0): ?>
                                <span class="status-out">Out of Stock</span>
                            <?php elseif ($item['stock'] <= 3): ?>
                                <span class="status-low">Low Stock</span>
                            <?php else: ?>
                                <span class="status-ok">In Stock</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" class="btn-primary">Update All Stock</button>
    </form>
</div>

<style>
.inventory-form table { width: 100%; border-collapse: collapse; }
.inventory-form th, .inventory-form td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #e5e7eb; }
.inventory-form th { background: #f9fafb; color: #6b7280; font-size: 0.85rem; }
.inventory-form input[type="number"] {
    width: 70px;
    padding: 0.5rem;
    border-radius: 6px;
    border: 1px solid #d1d5db;
}
.status-out { color: #dc2626; font-weight: 500; }
.status-low { color: #f59e0b; font-weight: 500; }
.status-ok { color: #10b981; font-weight: 500; }
</style>

<?php require '../admin_footer.php'; ?>