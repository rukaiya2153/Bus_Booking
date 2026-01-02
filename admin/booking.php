<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include 'includes/db.php';

/* ✅ FETCH BOOKINGS WITH PASSENGER + ROUTE */
$sql = "
SELECT 
    b.id,
    ud.name AS user_name,
    r.source,
    r.destination,
    b.seat_no,
    b.status
FROM bookings b
LEFT JOIN user_details ud ON b.id = ud.booking_id
LEFT JOIN trips t ON b.trip_id = t.id
LEFT JOIN routes r ON t.route_id = r.id
ORDER BY b.id DESC
LIMIT 7
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Bookings</title>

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
        .card {
            border-radius:14px;
            border:none;
            box-shadow:0 10px 20px rgba(0,0,0,0.05);
        }
        .badge-confirmed {
            background:#22C55E;
        }
        .badge-pending {
            background:#F59E0B;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>🚌 BusAdmin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="routes.php"><i class="bi bi-geo-alt me-2"></i>Manage Routes</a>
    <a href="buses.php"><i class="bi bi-bus-front me-2"></i>Manage Buses</a>
    <a href="trips.php"><i class="bi bi-calendar-event me-2"></i>Trips</a>
    <a class="active" href="booking.php"><i class="bi bi-ticket-perforated me-2"></i>Bookings</a>
    <a href="payments.php"><i class="bi bi-cash-stack me-2"></i>Payments</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <h4 class="mb-4">All Bookings</h4>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Passenger</th>
                        <th>Route</th>
                        <th>Seat No</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {

                        $badgeClass = ($row['status'] == 'CONFIRMED')
                            ? 'badge-confirmed'
                            : 'badge-pending';

                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['user_name']}</td>
                            <td>{$row['source']} → {$row['destination']}</td>
                            <td>{$row['seat_no']}</td>
                            <td>
                                <span class='badge $badgeClass'>
                                    {$row['status']}
                                </span>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr>
                        <td colspan='5' class='text-center'>No bookings found</td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>