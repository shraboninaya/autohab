<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoHub - Automobile Management System</title>
    <link rel="stylesheet" href="<?php echo ASSET_URL; ?>style.css">
</head>
<body>

    <header class="navbar">
        <a href="<?php echo url("main", "home"); ?>" class="logo">AutoHub</a>

        <nav>
            <a href="<?php echo url("main", "home"); ?>">Home</a>
            <a href="<?php echo url("main", "vehicle"); ?>">Vehicles</a>
            <?php if (isset($_SESSION["user"])): ?>
                <a href="<?php echo dashboardUrl(); ?>">Dashboard</a>
                <a href="<?php echo url("main", "auth", "logout"); ?>">Logout (<?php echo e($_SESSION["user"]["name"]); ?>)</a>
            <?php else: ?>
                <a href="<?php echo url("main", "auth", "login"); ?>">Login</a>
                <a href="<?php echo url("main", "auth", "register"); ?>">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if (!empty($_SESSION["flash"])): ?>
        <p class="flash"><?php echo e($_SESSION["flash"]); ?></p>
        <?php unset($_SESSION["flash"]); ?>
    <?php endif; ?>
