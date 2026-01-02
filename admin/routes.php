<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include 'includes/db.php';

/* =====================
   ADD ROUTE
===================== */
if (isset($_POST['add'])) {
    $source = $_POST['source'];
    $dest = $_POST['destination'];
    $distance = $_POST['distance'];

    $conn->query(
        "INSERT INTO routes (source, destination, distance)
         VALUES ('$source','$dest','$distance')"
    );

    header("Location: routes.php");
    exit;
}

/* =====================
   DELETE ROUTE
===================== */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM routes WHERE id = $id");
    header("Location: routes.php");
    exit;
}

/* =====================
   UPDATE ROUTE
===================== */
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $source = $_POST['source'];
    $dest = $_POST['destination'];
    $distance = $_POST['distance'];

    $conn->query(
        "UPDATE routes 
         SET source='$source', destination='$dest', distance='$distance'
         WHERE id=$id"
    );

    header("Location: routes.php");
    exit;
}

/* =====================
   FETCH ROUTE FOR EDIT
===================== */
$editRoute = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = $conn->query("SELECT * FROM routes WHERE id=$id");
    if ($res->num_rows) {
        $editRoute = $res->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Routes</title>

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
    <a class="active" href="routes.php"><i class="bi bi-geo-alt me-2"></i>Manage Routes</a>
    <a href="buses.php"><i class="bi bi-bus-front me-2"></i>Manage Buses</a>
    <a href="trips.php"><i class="bi bi-calendar-event me-2"></i>Trips</a>
    <a href="booking.php"><i class="bi bi-ticket-perforated me-2"></i>Bookings</a>
    <a href="payments.php"><i class="bi bi-cash-stack me-2"></i>Payments</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<h4 class="mb-4">Manage Routes</h4>

<!-- ADD / EDIT FORM -->
<div class="card mb-4">
<div class="card-body">
<h6 class="mb-3"><?= $editRoute ? 'Edit Route' : 'Add New Route' ?></h6>

<form method="POST" class="row g-3">

<input type="hidden" name="id" value="<?= $editRoute['id'] ?? '' ?>">

<div class="col-md-4">
    <label class="form-label">Source</label>
    <input type="text" name="source" class="form-control"
           value="<?= $editRoute['source'] ?? '' ?>" required>
</div>

<div class="col-md-4">
    <label class="form-label">Destination</label>
    <input type="text" name="destination" class="form-control"
           value="<?= $editRoute['destination'] ?? '' ?>" required>
</div>

<div class="col-md-4">
    <label class="form-label">Distance (km)</label>
    <input type="number" name="distance" class="form-control"
           value="<?= $editRoute['distance'] ?? '' ?>" required>
</div>

<div class="col-12">
<?php if ($editRoute) { ?>
    <button name="update" class="btn btn-success">
        <i class="bi bi-check-circle"></i> Update Route
    </button>
    <a href="routes.php" class="btn btn-secondary ms-2">Cancel</a>
<?php } else { ?>
    <button name="add" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Route
    </button>
<?php } ?>
</div>

</form>
</div>
</div>

<!-- ROUTES TABLE -->
<div class="card">
<div class="card-body">
<h6 class="mb-3">All Routes</h6>

<table class="table table-bordered table-hover align-middle">
<thead class="table-light">
<tr>
    <th>ID</th>
    <th>Source</th>
    <th>Destination</th>
    <th>Distance (km)</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>

<?php
$r = $conn->query("SELECT * FROM routes ORDER BY id DESC");
while ($row = $r->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['source']}</td>
        <td>{$row['destination']}</td>
        <td>{$row['distance']}</td>
        <td>
            <a href='routes.php?edit={$row['id']}' class='btn btn-sm btn-warning'>
                <i class='bi bi-pencil'></i>
            </a>
            <a href='routes.php?delete={$row['id']}'
               onclick=\"return confirm('Delete this route?')\"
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