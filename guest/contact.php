<?php 
include 'header.php';
/* contact.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us | Bus Reservation</title>

<style>
.contact-wrapper {
    max-width: 900px;
    margin: 60px auto;
}

.contact-card {
    background: #fff;
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.contact-card h1 {
    color: #0d6efd;
    margin-bottom: 20px;
}

.contact-info {
    display: flex;
    gap: 30px;
    margin-top: 25px;
}

.info-box {
    flex: 1;
    background: #f4f8ff;
    padding: 25px;
    border-radius: 12px;
}

.info-box h3 {
    margin-bottom: 10px;
    color: #0d6efd;
}

.info-box p {
    color: #555;
    font-size: 16px;
}
</style>
</head>

<body>

<div class="contact-wrapper">
    <div class="contact-card">
        <h1>Contact Us</h1>
        <p>Have questions? We’re here to help you travel better.</p>

        <div class="contact-info">
            <div class="info-box">
                <h3> Email</h3>
                <p>support@busreservation.com</p>
            </div>

            <div class="info-box">
                <h3> Phone</h3>
                <p>+91 9876543210</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php include 'footer.php'; ?>