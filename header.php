<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech Learning Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <h1> TechLearning</h1>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="signup.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'signup.php' ? 'active' : ''; ?>">Sign Up</a></li>
                    <li><a href="login.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>">Login</a></li>
                    <li><a href="teaching_dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'teaching_dashboard.php' ? 'active' : ''; ?>">Dashboard</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>