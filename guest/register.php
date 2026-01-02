<?php
include 'db.php';
if($_POST){
$conn->query("
INSERT INTO users(name,email,password)
VALUES('{$_POST['name']}','{$_POST['email']}','{$_POST['password']}')
");
header("Location: login.php");
}
include 'header.php';
?>

<?php /* register.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Bus Reservation</title>

<style>
body {
    background: #f3f6fb;
    font-family: Arial, sans-serif;
}

.auth-container {
    max-width: 420px;
    margin: 80px auto;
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
    background: #0d6efd;
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
}

.auth-card button:hover {
    background: #0b5ed7;
}

.auth-links {
    margin-top: 15px;
    text-align: center;
}

.auth-links a {
    color: #0d6efd;
    text-decoration: none;
    font-size: 14px;
}
</style>
</head>

<body>

<div class="auth-container">
    <div class="auth-card">
        <h2>Register</h2>

        <form action="" method="post">
            <input type="text" name="name" placeholder="Name" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Password" required>

            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <button type="submit">Register</button>
        </form>

        <div class="auth-links">
            Already have an account?
            <a href="login.php">Login</a>
        </div>
    </div>
</div>

</body>
</html>


<?php include 'footer.php'; ?>
