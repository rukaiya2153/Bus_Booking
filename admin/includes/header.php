<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background:#F5F7FB;
            font-family: 'Segoe UI', sans-serif;
        }
        .sidebar {
            width:240px;
            min-height:100vh;
            background:#111827;
        }
        .sidebar a {
            color:#D1D5DB;
            text-decoration:none;
            padding:12px 20px;
            display:block;
        }
        .sidebar a:hover {
            background:#1F2937;
            color:#fff;
        }
        .content {
            margin-left:240px;
            padding:25px;
        }
        .card {
            border:none;
            border-radius:12px;
        }
    </style>
</head>

<body>
<div class="d-flex">

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-white text-center py-3">🚌 Bus Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="routes.php"><i class="bi bi-geo-alt"></i> Routes</a>
    <a href="buses.php"><i class="bi bi-bus-front"></i> Buses</a>
    <a href="trips.php"><i class="bi bi-calendar"></i> Trips</a>
    <a href="booking.php"><i class="bi bi-ticket"></i> Bookings</a>
    <a href="payments.php"><i class="bi bi-cash"></i> Payments</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
