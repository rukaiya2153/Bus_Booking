<?php
include 'db.php';

// Ensure user has verified OTP before accessing this page
if(!isset($_SESSION['email'])){
    header("Location: forgot_password.php");
    exit();
}

if($_POST){
    // Update with plain text password as requested
    $pass = $_POST['password']; 
    $email = $_SESSION['email'];
    
    // Update database
    $sql = "UPDATE users SET password='$pass' WHERE email='$email'";
    if($conn->query($sql)){
        session_destroy();
        echo "<script>alert('Password updated successfully!'); window.location='login.php';</script>";
        exit();
    }
}
include 'header.php';
?>

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto">
        <h4>Reset Password</h4>
        <form method="POST">
            <input type="password" name="password" class="form-control mb-2" placeholder="New Password" required>
            <button class="btn btn-success w-100">Reset</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>