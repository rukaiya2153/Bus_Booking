<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include 'includes/db.php';

/* =====================
   ADD BUS
===================== */
if (isset($_POST['add'])) {
    $bus = $_POST['bus_number'];
    $seats = $_POST['seats'];

    $conn->query(
        "INSERT INTO buses (bus_number, total_seats)
         VALUES ('$bus','$seats')"
    );

    header("Location: buses.php");
    exit;
}

/* =====================
   DELETE BUS
===================== */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM buses WHERE id = $id");
    header("Location: buses.php");
    exit;
}

/* =====================
   UPDATE BUS
===================== */
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $bus = $_POST['bus_number'];
    $seats = $_POST['seats'];

    $conn->query(
        "UPDATE buses 
         SET bus_number='$bus', total_seats='$seats'
         WHERE id=$id"
    );

    header("Location: buses.php");
    exit;
}

/* =====================
   FETCH BUS FOR EDIT
===================== */
$editBus = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM buses WHERE id=$id");
    if ($res->num_rows) {
        $editBus = $res->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Buses</title>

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
    <a class="active" href="buses.php"><i class="bi bi-bus-front me-2"></i>Manage Buses</a>
    <a href="trips.php"><i class="bi bi-calendar-event me-2"></i>Trips</a>
    <a href="booking.php"><i class="bi bi-ticket-perforated me-2"></i>Bookings</a>
    <a href="payments.php"><i class="bi bi-cash-stack me-2"></i>Payments</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<h4 class="mb-4">Manage Buses</h4>

<!-- ADD / EDIT FORM -->
<div class="card mb-4">
<div class="card-body">
<h6 class="mb-3"><?= $editBus ? 'Edit Bus' : 'Add New Bus' ?></h6>

<form method="POST" class="row g-3">

<input type="hidden" name="id" value="<?= $editBus['id'] ?? '' ?>">

<div class="col-md-6">
    <label class="form-label">Bus Number</label>
    <input type="text" name="bus_number" class="form-control"
           value="<?= $editBus['bus_number'] ?? '' ?>" required>
</div>

<div class="col-md-6">
    <label class="form-label">Total Seats</label>
    <input type="number" name="seats" class="form-control"
           value="<?= $editBus['total_seats'] ?? '' ?>" required>
</div>

<div class="col-12">
<?php if ($editBus) { ?>
    <button name="update" class="btn btn-success">
        <i class="bi bi-check-circle"></i> Update Bus
    </button>
    <a href="buses.php" class="btn btn-secondary ms-2">Cancel</a>
<?php } else { ?>
    <button name="add" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Bus
    </button>
<?php } ?>
</div>

</form>
</div>
</div>

<!-- BUSES TABLE -->
<div class="card">
<div class="card-body">
<h6 class="mb-3">All Buses</h6>

<table class="table table-bordered table-hover align-middle">
<thead class="table-light">
<tr>
    <th>ID</th>
    <th>Bus Number</th>
    <th>Total Seats</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>

<?php
$b = $conn->query("SELECT * FROM buses ORDER BY id DESC");
while ($row = $b->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['bus_number']}</td>
        <td>{$row['total_seats']}</td>
        <td>
            <a href='buses.php?edit={$row['id']}' class='btn btn-sm btn-warning'>
                <i class='bi bi-pencil'></i>
            </a>
            <a href='buses.php?delete={$row['id']}'
               onclick=\"return confirm('Delete this bus?')\"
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