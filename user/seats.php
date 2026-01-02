<?php
include 'db.php';
$trip_id = $_GET['trip_id'];

$trip = $conn->query("
SELECT buses.total_seats
FROM trips
JOIN buses ON trips.bus_id = buses.id
WHERE trips.id = $trip_id
")->fetch_assoc();

$booked = [];
$q = $conn->query("SELECT seat_no FROM bookings WHERE trip_id = $trip_id");
while ($r = $q->fetch_assoc()) {
    $booked[] = $r['seat_no'];
}
$bookedCount = count($booked);
?>

<!DOCTYPE html>
<html>
<head>
<title>Select Seat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.seat {
    cursor: pointer;
    transition: 0.2s;
}
.seat:hover {
    transform: scale(1.1);
}
.seat.booked {
    background: #dc3545;
    cursor: not-allowed;
}
.seat.available {
    background: #198754;
}
.seat.selected {
    background: #0d6efd !important;
}
</style>
</head>

<!-- ✅ CORRECT BODY -->
<body class="d-flex flex-column min-vh-100">

<!-- ===== NAVBAR (FULL WIDTH) ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#"> Bus Reservation</a>
  </div>
  <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="../guest/index.php">Logout</a>
        </li>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<main class="flex-grow-1">

<div class="container mt-4">

<h3 class="text-center mb-3">Select Your Seat</h3>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <span class="badge bg-danger">Booked: <?= $bookedCount ?></span>
    <span class="badge bg-success">Available: <?= $trip['total_seats'] - $bookedCount ?></span>
  </div>
  <div>
    Selected Seat:
    <span class="badge bg-primary" id="selectedSeat">None</span>
  </div>
</div>

<div class="row justify-content-center">

<?php for ($i = 1; $i <= $trip['total_seats']; $i++) { ?>
  <div class="col-2 mb-2 text-center">
    <?php if (in_array($i, $booked)) { ?>
      <div class="seat booked text-white p-2 rounded"><?= $i ?></div>
    <?php } else { ?>
      <div class="seat available text-white p-2 rounded"
           onclick="selectSeat(this, <?= $i ?>)">
        <?= $i ?>
      </div>
    <?php } ?>
  </div>
<?php } ?>

</div>

<form action="payment.php" method="GET" class="text-center mt-4">
  <input type="hidden" name="trip_id" value="<?= $trip_id ?>">
  <input type="hidden" name="seat_no" id="seatInput">
  <button id="payBtn" class="btn btn-primary px-5" disabled>
    Proceed to Payment
  </button>
</form>

</div>
</main>

<!-- ===== FOOTER (FULL WIDTH + STICKY) ===== -->
<footer class="bg-primary text-white py-3 mt-auto">
  <div class="container-fluid text-center">
    <p class="mb-1">@2025 MCA Bus Reservation System</p>
    <small>Safe • Fast • Reliable</small>
  </div>
</footer>

<script>
function selectSeat(el, seat) {

  document.querySelectorAll('.seat.selected').forEach(s => {
    s.classList.remove('selected');
  });

  el.classList.add('selected');

  document.getElementById('selectedSeat').innerText = seat;
  document.getElementById('seatInput').value = seat;
  document.getElementById('payBtn').disabled = false;
}
</script>

</body>
</html>
