<?php include 'header.php'; ?>

<?php /* services.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Services | Bus Reservation</title>

<style>
.services-wrapper {
    max-width: 1100px;
    margin: 60px auto;
}

.services-title {
    text-align: center;
    margin-bottom: 40px;
}

.services-title h1 {
    color: #0d6efd;
}

.service-grid {
    display: flex;
    gap: 30px;
}

.service-card {
    background: #fff;
    flex: 1;
    padding: 35px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.12);
}

.service-icon {
    font-size: 40px;
    color: #0d6efd;
    margin-bottom: 15px;
}

.service-card h3 {
    margin-bottom: 10px;
}

.service-card p {
    color: #666;
}
</style>
</head>

<body>

<div class="services-wrapper">
    <div class="services-title">
        <h1>Our Services</h1>
        <p>Everything you need for a smooth journey</p>
    </div>

    <div class="service-grid">
        <div class="service-card">
            <div class="service-icon">🚌</div>
            <h3>Search Buses</h3>
            <p>Find available buses instantly based on route and date.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">💺</div>
            <h3>Seat Selection</h3>
            <p>Choose your preferred seats after secure login.</p>
        </div>

        <div class="service-card">
            <div class="service-icon">📍</div>
            <h3>Live Tracking</h3>
            <p>Track your booking and bus location in real time.</p>
        </div>
    </div>
</div>

</body>
</html>

<?php include 'footer.php'; ?>
