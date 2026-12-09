<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../auth.php';

$order_id = (int) ($_GET['id'] ?? 0);

if ($order_id <= 0) {
    redirect('orders.php');
}

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $order_id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order) {
    redirect('orders.php');
}

// Get order items
$stmt = mysqli_prepare($conn, "SELECT * FROM order_items WHERE order_id = ? ORDER BY id");
mysqli_stmt_bind_param($stmt, 'i', $order_id);
mysqli_stmt_execute($stmt);
$items_result = mysqli_stmt_get_result($stmt);
$items = [];
while ($row = mysqli_fetch_assoc($items_result)) {
    $items[] = $row;
}

require_once '../admin_header.php';
?>

<div class="admin-page-header">
    <h1>Order #<?= e($order['order_number']) ?></h1>
    <p>Placed on <?= date('M d, Y H:i', strtotime($order['created_at'])) ?></p>
</div>

<div class="admin-grid-2">
    <div class="admin-card">
        <h2>Customer Details</h2>
        <div class="detail-grid">
            <div><span>Name:</span> <?= e($order['customer_name']) ?></div>
            <?php if ($order['table_number']): ?>
                <div><span>Table:</span> <?= e($order['table_number']) ?></div>
            <?php endif; ?>
            <?php if ($order['phone']): ?>
                <div><span>Phone:</span> <?= e($order['phone']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="admin-card">
        <h2>Order Status</h2>
        <?php
        $statuses = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];
        $current_idx = array_search($order['status'], $statuses);
        ?>
        <form method="post" action="update_order.php">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
            <select name="status" onchange="this.form.submit()">
                <?php foreach ($statuses as $i => $status): ?>
                    <option value="<?= $status ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
                        <?= ucfirst($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
</div>

<div class="admin-card">
    <h2>Order Items</h2>
    <?php if (!empty($items)): ?>
        <table class="order-items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['item_name']) ?></td>
                        <td><?= (int) $item['quantity'] ?></td>
                        <td><?= money($item['unit_price']) ?></td>
                        <td><?= money($item['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="order-total-row">
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong><?= money($order['total']) ?></strong></td>
                </tr>
            </tbody>
        </table>
    <?php else: ?>
        <p>No items found.</p>
    <?php endif; ?>
</div>

<style>
.detail-grid div { padding: 0.5rem 0; border-bottom: 1px solid #e5e7eb; }
.detail-grid span { font-weight: 500; color: #6b7280; }
.order-items-table { width: 100%; border-collapse: collapse; }
.order-items-table th, .order-items-table td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #e5e7eb; }
.order-items-table th { background: #f9fafb; color: #6b7280; }
.order-total-row td { border-top: 2px solid #e5e7eb; }
</style>

<?php require '../admin_footer.php'; ?>