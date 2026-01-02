<?php
include 'db.php';

/* ===== Get & clean input ===== */
$source = trim($_GET['source'] ?? '');
$destination = trim($_GET['destination'] ?? '');
$date = trim($_GET['travel_date'] ?? '');

/* ===== Prepared statement ===== */
$sql = "
SELECT 
    trips.id,
    trips.departure_time,
    trips.price,
    trips.travel_date,
    buses.bus_number,
    routes.source,
    routes.destination
FROM trips
JOIN buses ON trips.bus_id = buses.id
JOIN routes ON trips.route_id = routes.id
WHERE LOWER(TRIM(routes.source)) = LOWER(TRIM(?))
AND LOWER(TRIM(routes.destination)) = LOWER(TRIM(?))
AND trips.travel_date = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $source, $destination, $date);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Available Buses</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.page-bg{
min-height:90vh;
background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
url('images/homepage.jpg') center/cover;
}
</style>
</head>

<body>
 

<div class="page-bg py-5">
<div class="container">

<h2 class="text-white text-center mb-4">Available Buses</h2>

<!-- ===== DEBUG (REMOVE AFTER CONFIRMING) ===== -->
<div class="alert alert-info">
<b>DEBUG:</b><br>
Source: <?= htmlspecialchars($source) ?><br>
Destination: <?= htmlspecialchars($destination) ?><br>
Date: <?= htmlspecialchars($date) ?><br>
Rows Found: <?= $result->num_rows ?>
</div>

<?php if($result->num_rows > 0){ ?>
  <?php while($row = $result->fetch_assoc()){ ?>
    <div class="card mb-3">
      <div class="card-body d-flex justify-content-between">
        <div>
          <h5> Bus No: <?= $row['bus_number'] ?></h5>
          <p>
            <?= $row['source'] ?> → <?= $row['destination'] ?><br>
            Date: <?= $row['travel_date'] ?> |
            Time: <?= $row['departure_time'] ?>
          </p>
        </div>
        <div class="text-end">
          <h5 class="text-success">₹<?= $row['price'] ?></h5>
          <a href="seats.php?trip_id=<?= $row['id'] ?>"
             class="btn btn-primary mt-2">Select Seat</a>
        </div>
      </div>
    </div>
  <?php } ?>
<?php } else { ?>
  <div class="alert alert-warning text-center">
    No buses found<br>
    <a href="index.php" class="btn btn-dark mt-2">Back to Search</a>
  </div>
<?php } ?>

</div>
</div>
<!-- ===== FOOTER ===== -->
<footer class="py-3 text-center bg-primary text-white ">
  <div class="container">
    <p class="mb-1">@2025 MCA Bus Reservation System</p>
    <small>Safe • Fast • Reliable</small>
  </div>
</footer>
</body>
</html>
