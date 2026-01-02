<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include 'includes/db.php';

/* =====================
   ADD TRIP
===================== */
if (isset($_POST['add'])) {
    $bus   = $_POST['bus_id'];
    $route = $_POST['route_id'];
    $date  = $_POST['date'];
    $time  = $_POST['time'];
    $price = $_POST['price'];

    $conn->query(
        "INSERT INTO trips (bus_id, route_id, travel_date, departure_time, price)
         VALUES ('$bus','$route','$date','$time','$price')"
    );

    header("Location: trips.php");
    exit;
}

/* =====================
   DELETE TRIP
===================== */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM trips WHERE id = $id");
    header("Location: trips.php");
    exit;
}

/* =====================
   UPDATE TRIP
===================== */
if (isset($_POST['update'])) {
    $id    = (int) $_POST['id'];
    $bus   = $_POST['bus_id'];
    $route = $_POST['route_id'];
    $date  = $_POST['date'];
    $time  = $_POST['time'];
    $price = $_POST['price'];

    $conn->query(
        "UPDATE trips SET
            bus_id='$bus',
            route_id='$route',
            travel_date='$date',
            departure_time='$time',
            price='$price'
         WHERE id=$id"
    );

    header("Location: trips.php");
    exit;
}

/* =====================
   FETCH TRIP FOR EDIT
===================== */
$editTrip = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM trips WHERE id=$id");
    if ($res->num_rows) {
        $editTrip = $res->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Trips</title>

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
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>🚌 BusAdmin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="routes.php"><i class="bi bi-geo-alt me-2"></i>Manage Routes</a>
    <a href="buses.php"><i class="bi bi-bus-front me-2"></i>Manage Buses</a>
    <a class="active" href="trips.php"><i class="bi bi-calendar-event me-2"></i>Trips / Schedules</a>
    <a href="booking.php"><i class="bi bi-ticket-perforated me-2"></i>Bookings</a>
    <a href="payments.php"><i class="bi bi-cash-stack me-2"></i>Payments</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<h4 class="mb-4">Manage Trips / Schedules</h4>

<!-- ADD / EDIT FORM -->
<div class="card mb-4">
<div class="card-body">
<h6 class="mb-3"><?= $editTrip ? 'Edit Trip' : 'Add New Trip' ?></h6>

<form method="POST" class="row g-3">

<input type="hidden" name="id" value="<?= $editTrip['id'] ?? '' ?>">

<div class="col-md-6">
<label class="form-label">Bus</label>
<select name="bus_id" class="form-select" required>
<?php
$b = $conn->query("SELECT * FROM buses");
while ($row = $b->fetch_assoc()) {
    $sel = ($editTrip && $editTrip['bus_id'] == $row['id']) ? 'selected' : '';
    echo "<option value='{$row['id']}' $sel>{$row['bus_number']}</option>";
}
?>
</select>
</div>

<div class="col-md-6">
<label class="form-label">Route</label>
<select name="route_id" class="form-select" required>
<?php
$r = $conn->query("SELECT * FROM routes");
while ($row = $r->fetch_assoc()) {
    $sel = ($editTrip && $editTrip['route_id'] == $row['id']) ? 'selected' : '';
    echo "<option value='{$row['id']}' $sel>{$row['source']} → {$row['destination']}</option>";
}
?>
</select>
</div>

<div class="col-md-4">
<label class="form-label">Travel Date</label>
<input type="date" name="date" class="form-control"
       value="<?= $editTrip['travel_date'] ?? '' ?>" required>
</div>

<div class="col-md-4">
<label class="form-label">Departure Time</label>
<input type="time" name="time" class="form-control"
       value="<?= $editTrip['departure_time'] ?? '' ?>" required>
</div>

<div class="col-md-4">
<label class="form-label">Ticket Price (₹)</label>
<input type="number" name="price" class="form-control"
       value="<?= $editTrip['price'] ?? '' ?>" required>
</div>

<div class="col-12">
<?php if ($editTrip) { ?>
    <button name="update" class="btn btn-success">
        <i class="bi bi-check-circle"></i> Update Trip
    </button>
    <a href="trips.php" class="btn btn-secondary ms-2">Cancel</a>
<?php } else { ?>
    <button name="add" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Trip
    </button>
<?php } ?>
</div>

</form>
</div>
</div>

<!-- TRIPS TABLE -->
<div class="card">
<div class="card-body">
<h6 class="mb-3">All Trips</h6>

<table class="table table-bordered table-hover align-middle">
<thead class="table-light">
<tr>
    <th>ID</th>
    <th>Bus</th>
    <th>Route</th>
    <th>Date</th>
    <th>Time</th>
    <th>Price (₹)</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>

<?php
$q = $conn->query("
SELECT 
    t.id,
    b.bus_number,
    r.source,
    r.destination,
    t.travel_date,
    t.departure_time,
    t.price
FROM trips t
JOIN buses b ON t.bus_id = b.id
JOIN routes r ON t.route_id = r.id
ORDER BY t.id DESC
");

while ($row = $q->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['bus_number']}</td>
        <td>{$row['source']} → {$row['destination']}</td>
        <td>{$row['travel_date']}</td>
        <td>{$row['departure_time']}</td>
        <td>{$row['price']}</td>
        <td>
            <a href='trips.php?edit={$row['id']}' class='btn btn-sm btn-warning'>
                <i class='bi bi-pencil'></i>
            </a>
            <a href='trips.php?delete={$row['id']}'
               onclick=\"return confirm('Delete this trip?')\"
               class='btn btn-sm btn-danger'>
                <i class='bi bi-trash'></i>
            </a>
        </td>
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