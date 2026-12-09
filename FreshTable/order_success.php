<?php
require_once 'config.php';
require_once 'includes/functions.php';

$order_number = $_GET['order'] ?? null;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed — FreshTable</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .order-success {
            text-align: center;
            padding: 3rem 1rem;
        }
        .order-icon {
            width: 80px;
            height: 80px;
            margin-bottom: 1.5rem;
            fill: #10b981;
            animation: scaleIn 0.5s ease-out;
        }
        .order-number {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.5rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }
        .order-message {
            color: var(--text-dim);
            margin-bottom: 1.5rem;
        }
        .order-actions {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            max-width: 400px;
            margin: 0 auto;
        }
        @keyframes scaleIn {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="order-success">
        <?php if ($order_number): ?>
            <svg class="order-icon" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
            <h1>Thank you for your order!</h1>
            <div class="order-number">#<?= e($order_number) ?></div>
            <p class="order-message">Your order has been placed successfully. Our kitchen is preparing your meal!</p>
            <p class="order-message">Estimated preparation time: 15-20 minutes.</p>
        <?php else: ?>
            <svg class="order-icon" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V4h2v5z"/>
            </svg>
            <h1>Order Not Found</h1>
            <p class="order-message">We couldn't find your order information.</p>
        <?php endif; ?>
        <div class="order-actions">
            <a href="index.php" class="btn-primary btn-full">View Menu</a>
            <a href="cart.php" class="btn-ghost btn-full">View Cart</a>
        </div>
    </div>
</body>
</html>