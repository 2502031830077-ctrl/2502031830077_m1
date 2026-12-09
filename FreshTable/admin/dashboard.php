<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once 'auth.php';

// Get order statistics
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
$totalOrders = mysqli_fetch_assoc($result)['total'] ?? 0;

$result = mysqli_query($conn, "SELECT SUM(total) as total FROM orders");
$totalRevenue = mysqli_fetch_assoc($result)['total'] ?? 0;

$result = mysqli_query($conn, "SELECT COUNT(*) as low_stock FROM menu_items WHERE stock <= 3");
$lowStockItems = mysqli_fetch_assoc($result)['low_stock'] ?? 0;

$result = mysqli_query($conn, "SELECT COUNT(*) as pending FROM orders WHERE status = 'pending'");
$pendingOrders = mysqli_fetch_assoc($result)['pending'] ?? 0;

// Get recent orders
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
$recentOrders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $recentOrders[] = $row;
}

require_once '../admin_header.php';
?>

<div class="admin-page-header">
    <h1>Admin Dashboard</h1>
    <p>Restaurant Management System</p>
</div>

<div class="admin-grid-3">
    <div class="admin-card admin-card-stat">
        <h3>Total Orders</h3>
        <div class="stat-value"><?= $totalOrders ?></div>
    </div>
    <div class="admin-card admin-card-stat">
        <h3>Total Revenue</h3>
        <div class="stat-value">₹<?= number_format($totalRevenue, 2) ?></div>
    </div>
    <div class="admin-card admin-card-stat">
        <h3>Low Stock Items</h3>
        <div class="stat-value"><?= $lowStockItems ?></div>
    </div>
</div>

<div class="admin-grid-2">
    <div class="admin-card">
        <h2>Pending Orders (<?= $pendingOrders ?>)</h2>
        <?php if ($pendingOrders > 0): ?>
            <ul class="pending-orders-list">
                <?php foreach ($recentOrders as $order): ?>
                    <?php if ($order['status'] === 'pending'): ?>
                        <li>
                            <a href="order_view.php?id=<?= $order['id'] ?>">
                                <strong>#<?= e($order['order_number']) ?></strong>
                                <span><?= money($order['total']) ?></span>
                                <?= date('M d, H:i', strtotime($order['created_at'])) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No pending orders.</p>
        <?php endif; ?>
    </div>

    <div class="admin-card">
        <h2>Quick Actions</h2>
        <div class="quick-actions">
            <a href="orders.php" class="quick-link">
                <svg width="24" height="24"><circle cx="12" cy="12" r="10" fill="#6366f1"/><path d="M9 12l2 2 4-4" stroke="#fff" stroke-width="2" fill="none"/></svg>
                View All Orders
            </a>
            <a href="menu.php" class="quick-link">
                <svg width="24" height="24"><rect x="3" y="3" width="18" height="18" fill="#6366f1" rx="2"/><path d="M3 9h18" stroke="#fff" stroke-width="2" fill="none"/></svg>
                Manage Menu
            </a>
            <a href="inventory.php" class="quick-link">
                <svg width="24" height="24"><path d="M4 4v16h16V4H4zm14 14H6V6h12z" fill="#6366f1"/><path d="M8 8h8v8H8z" fill="#fff"/></svg>
                Update Inventory
            </a>
        </div>
    </div>
</div>

<style>
.stat-value {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text);
    margin-top: 0.5rem;
}
.stat-value.accent { color: var(--accent); }
.pending-orders-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.pending-orders-list li {
    padding: 0.75rem;
    border-bottom: 1px solid var(--border);
}
.pending-orders-list li:last-child { border-bottom: none; }
.pending-orders-list a {
    text-decoration: none;
    color: var(--text);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.pending-orders-list a:hover { background: var(--surface-hover); }
.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.quick-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    background: var(--surface);
    border-radius: 8px;
    text-decoration: none;
    color: var(--text);
    border: 1px solid var(--border);
}
.quick-link:hover {
    background: var(--surface-hover);
}
.quick-link svg {
    flex-shrink: 0;
}
</style>

<?php require '../admin_footer.php'; ?>