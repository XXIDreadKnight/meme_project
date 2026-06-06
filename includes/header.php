<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MemeVault | Premium Memes</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- jQuery for interactivity requirement -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <nav>
        <div class="logo" style="font-weight: bold; color: var(--accent);">MEMEVAULT</div>
        <div class="menu">
            <a href="index.php">Home</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="upload.php">Upload</a>

                <?php $role = $_SESSION['role'] ?? 'user';
                if($role === 'admin' || $role === 'moderator'): 
                ?>
                    <a href="admin.php" style="color: var(--accent); font-weight: bold;">Dashboard</a>
                <?php endif; ?>

                <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container">