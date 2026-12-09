<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once 'auth.php';

// Get all orders
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

require_once '../admin_header.php';
?>

<div class="admin-page-header">
    <h1>Order Management</h1>
    <p>View and manage all customer orders</p>
</div>

<?php if (empty($orders)): ?>
    <div class="admin-card empty-note">
        <p>No orders found.</p>
    </div>
<?php else: ?>
    <div class="admin-card">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><a href="order_view.php?id=<?= $order['id'] ?>"><?= e($order['order_number']) ?></a></td>
                        <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                        <td><?= e($order['customer_name']) ?></td>
                        <td><?= money($order['total']) ?></td>
                        <td>
                            <?php
                            $status_class = match($order['status']) {
                                'pending' => 'status-pending',
                                'preparing' => 'status-preparing',
                                'ready' => 'status-ready',
                                'completed' => 'status-completed',
                                'cancelled' => 'status-cancelled',
                                default => ''
                            };
                            ?>
                            <span class="<?= $status_class ?>"><?= ucfirst($order['status']) ?></span>
                        </td>
                        <td>
                            <a href="order_view.php?id=<?= $order['id'] ?>" class="small-link">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<style>
.orders-table { width: 100%; border-collapse: collapse; }
.orders-table th, .orders-table td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border); }
.orders-table th { background: var(--surface-hover); color: var(--text-dim); font-size: 0.85rem; }
.orders-table tr:hover { background: var(--surface-hover); }
.status-pending { color: #f59e0b; font-weight: 500; }
.status-preparing { color: #3b82f6; font-weight: 500; }
.status-ready { color: #8b5cf6; font-weight: 500; }
.status-completed { color: #10b981; font-weight: 500; }
.status-cancelled { color: #ef4444; font-weight: 500; }
.small-link { color: var(--accent); text-decoration: none; }
.small-link:hover { text-decoration: underline; }
</style>

<?php require '../admin_footer.php'; ?>