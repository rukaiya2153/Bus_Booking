<?php
session_start();
include 'includes/db.php';

$error = '';

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Wrong username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background:#F5F7FB;
    font-family:'Segoe UI', sans-serif;
}
.login-card {
    width:350px;
    border-radius:16px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
}
.brand {
    color:#4F46E5;
    font-weight:700;
}
</style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card login-card p-4">
    <div class="text-center mb-3">
        <h3 class="brand">🚌 BusAdmin</h3>
        <p class="text-muted mb-0">Admin Login Panel</p>
    </div>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </button>

        <?php
        if ($error != '') {
            echo "<div class='alert alert-danger mt-3'>$error</div>";
        }
        ?>
    </form>
</div>

</body>
</html>
