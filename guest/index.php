<?php
include 'db.php';
include 'header.php';

/* =========================
   SEARCH LOGIC (SOURCE + DEST + DATE)
========================= */
$where = "WHERE 1";

if (!empty($_GET['source'])) {
    $source = $conn->real_escape_string($_GET['source']);
    $where .= " AND routes.source LIKE '%$source%'";
}

if (!empty($_GET['destination'])) {
    $destination = $conn->real_escape_string($_GET['destination']);
    $where .= " AND routes.destination LIKE '%$destination%'";
}

if (!empty($_GET['travel_date'])) {
    $date = $conn->real_escape_string($_GET['travel_date']);
    $where .= " AND trips.travel_date = '$date'";
}

/* =========================
   FETCH RUNNING BUSES
========================= */
$buses = $conn->query("
    SELECT 
        buses.bus_number,
        routes.source,
        routes.destination,
        trips.travel_date
    FROM trips
    JOIN buses ON trips.bus_id = buses.id
    JOIN routes ON trips.route_id = routes.id
    $where
    ORDER BY trips.travel_date ASC
");
?>

<!-- HERO SECTION -->
<section class="hero text-center">
<div class="container">
<h1 class="fw-bold">Find Your Bus</h1>
<p class="lead">Search running buses easily</p>

<!-- SEARCH FORM -->
<form class="row justify-content-center mt-4">

<div class="col-md-3 mb-2">
<input name="source" class="form-control"
       placeholder="From"
       value="<?= $_GET['source'] ?? '' ?>">
</div>

<div class="col-md-3 mb-2">
<input name="destination" class="form-control"
       placeholder="To"
       value="<?= $_GET['destination'] ?? '' ?>">
</div>

<div class="col-md-2 mb-2">
<input type="date"
       name="travel_date"
       class="form-control"
       value="<?= $_GET['travel_date'] ?? '' ?>">
</div>

<div class="col-md-2 mb-2">
<button class="btn btn-warning w-100">Search</button>
</div>

</form>
</div>
</section>

<!-- BUS LIST -->
<div class="container mt-5">

<h4 class="mb-3">Running Buses</h4>

<div class="row">

<?php if ($buses->num_rows > 0): ?>
    <?php while ($b = $buses->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
            <div class="card p-3">
                <h5> <?= htmlspecialchars($b['bus_number']) ?></h5>
                <p><?= htmlspecialchars($b['source']) ?> → <?= htmlspecialchars($b['destination']) ?></p>
                <p><b>Date:</b> <?= htmlspecialchars($b['travel_date']) ?></p>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="col-12">
        <div class="alert alert-info">
            No buses found for selected criteria.
        </div>
    </div>
<?php endif; ?>

</div>
</div>

<?php include 'footer.php'; ?>
