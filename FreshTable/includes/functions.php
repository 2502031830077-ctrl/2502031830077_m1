<?php
/**
 * FreshTable — shared helper functions
 * Included after config.php on every page that needs it.
 */

/** Escape a string for safe HTML output. */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/** Format a number as rupees, e.g. 240.00 -> "₹240.00" */
function money($amount) {
    return '₹' . number_format((float) $amount, 2);
}

/** Redirect and stop execution. */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/** Generate a short, human-readable order number like FT-7K3D2A. */
function generate_order_number() {
    return 'FT-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

/** The cart lives in the session as [menu_item_id => quantity]. */
function &cart_session() {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

/** Total number of items (sum of quantities) currently in the cart. */
function cart_item_count() {
    $cart = cart_session();
    return array_sum($cart);
}

/** Get cart items with full details from database */
function get_cart_items() {
    $cart = cart_session();
    if (empty($cart)) return [];

    $items = [];
    $ids = implode(',', array_keys($cart));
    $result = mysqli_query($GLOBALS['conn'], "SELECT * FROM menu_items WHERE id IN ($ids)");

    while ($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $cart[$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $items[] = $row;
    }
    return $items;
}

/** Calculate cart total */
function cart_total() {
    $items = get_cart_items();
    $total = 0;
    foreach ($items as $item) {
        $total += $item['subtotal'];
    }
    return $total;
}

/** Add item to cart */
function add_to_cart($item_id, $quantity = 1) {
    $cart = &cart_session();
    if (isset($cart[$item_id])) {
        $cart[$item_id] += $quantity;
    } else {
        $cart[$item_id] = $quantity;
    }
}

/** Remove item from cart */
function remove_from_cart($item_id) {
    $cart = &cart_session();
    unset($cart[$item_id]);
}

/** Clear the entire cart */
function clear_cart() {
    $_SESSION['cart'] = [];
}

/** Is the current visitor a logged-in admin? */
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/** Require admin login, redirect to login page if not authenticated */
function require_admin() {
    if (!is_admin_logged_in()) {
        redirect('login.php');
    }
}

/** Safe error message display */
function display_error($message) {
    return '<div class="error-msg">' . e($message) . '</div>';
}

/** Safe success message display */
function display_success($message) {
    return '<div class="success-msg">' . e($message) . '</div>';
}