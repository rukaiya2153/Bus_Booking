<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include 'includes/db.php';

/* ✅ FETCH PAYMENTS WITH PASSENGER NAME */
$sql = "
SELECT 
    p.id,
    ud.name AS user_name,
    p.amount,
    p.payment_method,
    p.payment_status,
    p.payment_date
FROM payments p
LEFT JOIN bookings b ON p.booking_id = b.id
LEFT JOIN user_details ud ON b.id = ud.booking_id
ORDER BY p.payment_date DESC
LIMIT 7
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>

    <!-- Bootstrap -->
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
        .badge-paid {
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
    <a href="booking.php"><i class="bi bi-ticket-perforated me-2"></i>Bookings</a>
    <a class="active" href="payments.php"><i class="bi bi-cash-stack me-2"></i>Payments</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <h4 class="mb-4">All Payments</h4>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Passenger</th>
                        <th>Amount (₹)</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {

                        $badgeClass = ($row['payment_status'] == 'SUCCESS')
                            ? 'badge-paid'
                            : 'badge-pending';

                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['user_name']}</td>
                            <td>{$row['amount']}</td>
                            <td>{$row['payment_method']}</td>
                            <td>
                                <span class='badge $badgeClass'>
                                    {$row['payment_status']}
                                </span>
                            </td>
                            <td>{$row['payment_date']}</td>
                        </tr>";
                    }
                } else {
                    echo "<tr>
                        <td colspan='6' class='text-center'>No payments found</td>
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