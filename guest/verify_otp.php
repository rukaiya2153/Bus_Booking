<?php
include 'db.php';
if($_POST){
if($_POST['otp']==$_SESSION['otp']){
header("Location: reset_password.php");
}
}
include 'header.php';
?>

<div class="container mt-5">
<div class="card p-4 col-md-4 mx-auto">
<h4>Verify OTP</h4>
<form method="POST">
<input name="otp" class="form-control mb-2" placeholder="Enter OTP" required>
<button class="btn btn-primary w-100">Verify</button>
</form>
</div>
</div>

<?php include 'footer.php'; ?>
