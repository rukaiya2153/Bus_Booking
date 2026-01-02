<?php
include 'db.php';
if($_POST){
$q = $conn->query("
SELECT * FROM users WHERE email='{$_POST['email'] }' AND password='{$_POST['password']}'
");
if($q->num_rows){
$_SESSION['user_id']=$q->fetch_assoc()['id'];
header("Location: ../user/index.php");
}
}
include 'header.php';
?>

<?php /* login.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Bus Reservation</title>

<style>
body {
    background: #f3f6fb;
    font-family: Arial, sans-serif;
}

.auth-container {
    max-width: 420px;
    margin: 90px auto;
}

.auth-card {
    background: #fff;
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.auth-card h2 {
    margin-bottom: 20px;
}

.auth-card input {
    width: 100%;
    padding: 12px;
    margin-bottom: 14px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 15px;
}

.auth-card button {
    width: 100%;
    padding: 12px;
    background: #198754;
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
}

.auth-card button:hover {
    background: #157347;
}

.auth-links {
    margin-top: 15px;
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.auth-links a {
    color: #0d6efd;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="auth-container">
    <div class="auth-card">
        <h2>Login</h2>

        <form action="" method="post">
            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>
        </form>

        <div class="auth-links">
            <a href="forgot_password.php">Forgot password?</a>
            <a href="register.php">Register</a>
        </div>
    </div>
</div>

</body>
</html>


<?php include 'footer.php'; ?>
