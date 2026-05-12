<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine Shop</title>
    
    <link rel="stylesheet" href="assets/css/style.css">
    
    <script src="assets/js/shop.js" defer></script>
    <script src="assets/js/validation.js" defer></script>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="index.php?action=home" class="logo">Medicine Shop</a>
        
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?action=home">Home</a>
                <a href="index.php?action=profile">Profile (<?= htmlspecialchars($_SESSION['name']) ?>)</a>
                
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="index.php?action=manage_medicines" style="color: #27ae60; font-weight:bold;">Admin Panel</a>
                <?php endif; ?>
                
                <a href="index.php?action=logout" class="logout-btn">Logout</a>
                
            <?php else: ?>
                <a href="index.php?action=login">Login</a>
                <a href="index.php?action=register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>