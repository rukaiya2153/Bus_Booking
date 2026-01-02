<?php
include 'db.php';

// Load PHPMailer classes from your send_otp.php configuration
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if($_POST){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Verify email exists in the database
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Generate 6-digit OTP
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $_SESSION['otp'] = $otp;
        $_SESSION['email'] = $email;

        // PHPMailer configuration from your send_otp.php
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'r52401563@gmail.com'; //
            $mail->Password   = 'umzw tngh yzdz bysp'; //
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('r52401563@gmail.com', 'E Learn');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body    = "Your One-Time Password (OTP) is: <b>$otp</b>";

            $mail->send();
            header("Location: verify_otp.php");
            exit();
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('No account found with that email');</script>";
    }
}
include 'header.php';
?>

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto">
        <h4>Forgot Password</h4>
        <form method="POST">
            <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
            <button class="btn btn-warning w-100">Send OTP</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>