<?php
session_start();
include 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    }

    elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    }

    elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    }

    else {

        $check_user = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $check_user);

        if (mysqli_num_rows($result) > 0) {
            $error = "Username already exists";
        }

        else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (username, password)
                    VALUES ('$username', '$hashed_password')";

            if (mysqli_query($conn, $sql)) {
                $success = 'Account created successfully! You can now login.';
            } else {
                $error = "Error creating account";
            }

        }
    }
}
?>

<?php include 'header.php'; ?>

<body class="signup-page">
    <div class="form-container">
        <h2>Create Account</h2>

        <?php if ($error): ?>
            <div style="background:#f8d7da;color:#721c24;padding:1rem;border-radius:5px;margin-bottom:1rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="background:#d4edda;color:#155724;padding:1rem;border-radius:5px;margin-bottom:1rem;">
                <?php echo $success; ?>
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

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn">Sign Up</button>

            <div class="btn-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>

        </form>
    </div>
</body>

<?php include 'footer.php'; ?>