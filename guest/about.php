<?php 
include 'db.php';
include 'header.php';
/* about.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | Bus Reservation</title>

<style>
.about-wrapper {
    max-width: 1000px;
    margin: 60px auto;
    padding: 40px;
}

.about-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 40px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    text-align: center;
}

.about-card h1 {
    color: #0d6efd;
    margin-bottom: 15px;
}

.about-card p {
    font-size: 17px;
    color: #555;
    line-height: 1.7;
}

.about-stats {
    display: flex;
    justify-content: space-around;
    margin-top: 40px;
}

.stat-box {
    background: #f4f8ff;
    padding: 20px;
    border-radius: 12px;
    width: 30%;
}

.stat-box h2 {
    color: #0d6efd;
    margin-bottom: 5px;
    font-size: 20px;
}

.stat-box span {
    color: #666;
}
</style>
</head>

<body>

<div class="about-wrapper">
    <div class="about-card">
        <h1>About Us</h1>
        <p>
            We provide easy, fast, and secure online bus booking services.
            Our system connects passengers with reliable operators, making
            travel planning smooth and stress-free.
        </p>

        <div class="about-stats">
            <div class="stat-box">
                <h2>Safe Routes</h2>
                <span></span>
            </div>
            <div class="stat-box">
                <h2>Happy Travelers</h2>
                <span></span>
            </div>
            <div class="stat-box">
                <h2>24/7 Support</h2>
                <span></span>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php include 'footer.php'; ?>