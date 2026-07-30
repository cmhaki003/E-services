<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isAdminPage = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$basePath = $isAdminPage ? '../' : '';
$assetPath = $isAdminPage ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Services Burundi</title>
    <link rel="stylesheet" href="<?php echo $assetPath; ?>css/style.css?v=<?php echo file_exists(__DIR__ . '/../css/style.css') ? filemtime(__DIR__ . '/../css/style.css') : time(); ?>">
</head>
<body>
    <header class="site-header">
        <nav class="nav container">
            <a class="brand" href="<?php echo $basePath; ?>index.php">e-Services Burundi</a>
            <div class="nav-links">
                <a href="<?php echo $basePath; ?>index.php">Home</a>
                <a href="<?php echo $basePath; ?>services.php">Services</a>
                <a href="<?php echo $basePath; ?>contact.php">Contact</a>
                <a href="<?php echo $basePath; ?>help.php">Help</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                        <a href="<?php echo $basePath; ?>admin/dashboard.php">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo $basePath; ?>dashboard.php">Dashboard</a>
                    <?php endif; ?>
                    <a href="<?php echo $basePath; ?>profile.php">Profile</a>
                    <a href="<?php echo $basePath; ?>change_password.php">Change Password</a>
                    <a href="<?php echo $basePath; ?>logout.php">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $basePath; ?>login.php">Login</a>
                    <a href="<?php echo $basePath; ?>register.php">Register</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
