<?php
session_start();
include '../db.php';

$error = '';

if(isset($_POST['login'])){
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE admin_email='$email' AND ad_archived='false'");

    if(mysqli_num_rows($result) > 0){
        $admin = mysqli_fetch_assoc($result);
        if(password_verify($password, $admin['admin_pass'])){
            $_SESSION['admin']      = $admin['admin_name'];
            $_SESSION['admin_id']   = $admin['admin_id'];
            $_SESSION['admin_role'] = $admin['role'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = 'Incorrect password. Please try again.';
        }
    } else {
        $error = 'No admin account found with that email.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login — Lahore Zoo</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">

        <div class="logo-row">
            <img src="../images/logo.jpg" alt="Zoo Logo" onerror="this.style.display='none'">
            <h2>Lahore Zoo</h2>
        </div>

        <h1>Admin Login</h1>
        <p>Sign in to access the management dashboard</p>

        <?php if($error): ?>
            <div class="error-msg">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="admin@mail.com" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-full">Sign In →</button>
        </form>

        <p style="text-align:center; margin-top:20px; font-size:12px; color:var(--muted);">
            Lahore Zoo Management System &copy; 2026
        </p>
    </div>
</div>
</body>
</html>
