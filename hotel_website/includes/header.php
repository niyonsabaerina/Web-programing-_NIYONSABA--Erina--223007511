<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the current page name for active class
$current_page = basename($_SERVER['PHP_SELF']);

// Map page files to menu links for active highlighting
$page_map = [
    'dashboard.php' => 'dashboard.php',
    'index.html' => 'dashboard.php',
    'about.php' => 'about.php',
    'about.html' => 'about.php',
    'menu.php' => 'menu.php',
    'menu.html' => 'menu.php',
    'order.php' => 'order.php',
    'order_form.php' => 'order.php',
    'gallery.php' => 'gallery.php',
    'contact.php' => 'contact.php',
    'contact.html' => 'contact.php'
];

// Get the mapped page for active state
$active_page = $page_map[$current_page] ?? $current_page;

$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $cartItem) {
        $cartCount += isset($cartItem['qty']) ? (int)$cartItem['qty'] : 1;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NE Hotel | <?php echo $page_title ?? 'Home'; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- FIXED NAVBAR -->
<div class="navbar">
    <div class="logo">
        <h2>NE Hotel</h2>
    </div>
    
    <div class="menu">
        <a href="dashboard.php" class="<?php echo ($active_page == 'dashboard.php' || $current_page == 'index.html') ? 'active' : ''; ?>">Home</a>
        <a href="about.php" class="<?php echo ($active_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
        <a href="menu.php" class="<?php echo ($active_page == 'menu.php') ? 'active' : ''; ?>">Menu</a>
        <a href="order.php" class="<?php echo ($active_page == 'order.php') ? 'active' : ''; ?>">Order</a>
        <a href="gallery.php" class="<?php echo ($active_page == 'gallery.php') ? 'active' : ''; ?>">Gallery</a>
        <a href="contact.php" class="<?php echo ($active_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
    </div>
    
    <div class="auth">
        <a href="cart.php" class="cart-link">🛒 Cart (<?php echo $cartCount; ?>)</a>
        <?php if(isset($_SESSION['email'])): 
            $user = explode('@', $_SESSION['email'])[0];
        ?>
            <span>👋 Hello, <?php echo htmlspecialchars($user); ?></span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Sign Up</a>
        <?php endif; ?>
    </div>
</div>

<div class="main-content">