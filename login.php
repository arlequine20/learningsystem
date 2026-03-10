<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter username and password';
    }

    else {

        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {

                $_SESSION['username'] = $username;

                header("Location: teaching_dashboard.php");
                exit();

            } else {
                $error = "Incorrect password";
            }

        } else {
            $error = "User not found";
        }

    }
}
?>

<?php include 'header.php'; ?>

<body class="login-page">
    <div class="form-container">
        <h2>Login to Your Account</h2>

        <?php if ($error): ?>
            <div style="background:#f8d7da;color:#721c24;padding:1rem;border-radius:5px;margin-bottom:1rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn">Login</button>

            <div class="btn-link">
                Don't have an account? <a href="signup.php">Sign up here</a>
            </div>

        </form>
    </div>
</body>

<?php include 'footer.php'; ?>