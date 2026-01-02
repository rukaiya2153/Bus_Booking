<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include 'includes/db.php';

/* DASHBOARD COUNTS */
$totalRoutes   = $conn->query("SELECT COUNT(*) c FROM routes")->fetch_assoc()['c'];
$totalBuses    = $conn->query("SELECT COUNT(*) c FROM buses")->fetch_assoc()['c'];
$totalBookings = $conn->query("SELECT COUNT(*) c FROM bookings")->fetch_assoc()['c'];
$totalRevenue  = $conn->query("SELECT IFNULL(SUM(amount),0) s FROM payments")->fetch_assoc()['s'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bus Reservation Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background:#F5F7FB;
    font-family:'Segoe UI', sans-serif;
}
.sidebar {
    width:250px;
    min-height:100vh;
    background:#0F172A;
    position:fixed;
}
.sidebar h4 {
    color:#fff;
    padding:20px;
}
.sidebar a {
    display:block;
    padding:12px 20px;
    color:#CBD5E1;
    text-decoration:none;
}
.sidebar a:hover, .sidebar a.active {
    background:#1E293B;
    color:#fff;
}
.main {
    margin-left:250px;
    padding:25px;
}
.stat-card {
    border-radius:14px;
    padding:20px;
    background:#fff;
    box-shadow:0 10px 20px rgba(0,0,0,0.05);
}
.icon-box {
    width:45px;
    height:45px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
}
.topbar {
    background:#fff;
    padding:15px 25px;
    border-radius:14px;
    margin-bottom:25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>🚌 BusAdmin</h4>
    <a class="active" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="routes.php"><i class="bi bi-geo-alt me-2"></i>Manage Routes</a>
    <a href="buses.php"><i class="bi bi-bus-front me-2"></i>Manage Buses</a>
    <a href="trips.php"><i class="bi bi-calendar-event me-2"></i>Trips</a>
    <a href="booking.php"><i class="bi bi-ticket-perforated me-2"></i>Bookings</a>
    <a href="payments.php"><i class="bi bi-cash-stack me-2"></i>Payments</a>
    <a href="users.php"><i class="bi bi-cash-stack me-2"></i>Users</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- TOP BAR -->
<div class="topbar">
    <h4 class="mb-0">Dashboard Overview</h4>
    <strong>Admin</strong>
</div>

<!-- STATS -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between">
            <div>
                <h6>Total Routes</h6>
                <h3><?= $totalRoutes ?></h3>
            </div>
            <div class="icon-box bg-primary text-white">
                <i class="bi bi-map"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between">
            <div>
                <h6>Total Buses</h6>
                <h3><?= $totalBuses ?></h3>
            </div>
            <div class="icon-box bg-warning text-white">
                <i class="bi bi-bus-front"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between">
            <div>
                <h6>Total Bookings</h6>
                <h3><?= $totalBookings ?></h3>
            </div>
            <div class="icon-box bg-success text-white">
                <i class="bi bi-ticket"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between">
            <div>
                <h6>Total Revenue</h6>
                <h3>₹<?= $totalRevenue ?></h3>
            </div>
            <div class="icon-box bg-info text-white">
                <i class="bi bi-cash"></i>
            </div>
        </div>
    </div>
</div>

<!-- RECENT BOOKINGS (FIXED) -->
<div class="card border-0 shadow-sm">
<div class="card-body">
<h5 class="mb-3">Recent Bookings</h5>

<table class="table align-middle">
<tr>
    <th>Passenger</th>
    <th>Seat</th>
    <th>Status</th>
</tr>

<?php
$q = "
SELECT 
    ud.name,
    b.seat_no,
    b.status
FROM bookings b
LEFT JOIN user_details ud ON b.id = ud.booking_id
ORDER BY b.id DESC
LIMIT 7
";

$r = $conn->query($q);
while ($row = $r->fetch_assoc()) {

    $badge = ($row['status'] === 'CONFIRMED')
        ? 'bg-success'
        : 'bg-warning';

    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['seat_no']}</td>
        <td><span class='badge $badge'>{$row['status']}</span></td>
    </tr>";
}
?>
</table>

</div>
</div>

</div>

</body>
</html>