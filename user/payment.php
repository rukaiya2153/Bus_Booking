<?php
include 'db.php';
$trip_id = $_GET['trip_id'];
$seat_no = $_GET['seat_no'];

$price = $conn->query(
    "SELECT price FROM trips WHERE id = $trip_id"
)->fetch_assoc()['price'];

$upi = "upi://pay?pa=demo@upi&pn=BusReservation&am=$price&cu=INR";
?>

<!DOCTYPE html>
<html>
<head>
<title>QR Payment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<!-- FLEX LAYOUT -->
<body class="d-flex flex-column min-vh-100">

<!-- ===== NAVBAR ===== -->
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

<!-- ===== CENTER CONTENT ===== -->
<main class="flex-grow-1 d-flex justify-content-center align-items-center">

  <div class="card shadow-lg" style="max-width:380px; width:100%;">
    <div class="card-body text-center">

      <h4 class="mb-3">Scan & Pay</h4>

      <img
        src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?= urlencode($upi) ?>"
        class="img-fluid mb-3"
        alt="QR Code"
      >

      <p class="mb-3">
        <strong>Amount:</strong> ₹<?= $price ?><br>
        <strong>Seat No:</strong> <?= $seat_no ?>
      </p>

      <form action="user_details.php" method="POST">
        <input type="hidden" name="trip_id" value="<?= $trip_id ?>">
        <input type="hidden" name="seat_no" value="<?= $seat_no ?>">
        <input type="hidden" name="amount" value="<?= $price ?>">

        <button class="btn btn-success w-100">
          I Have Paid
        </button>
      </form>

    </div>
  </div>

</main>

<!-- ===== FOOTER ===== -->
<footer class="bg-primary text-white py-3 mt-auto">
  <div class="container-fluid text-center">
    <p class="mb-1">@2025 MCA Bus Reservation System</p>
    <small>Safe • Fast • Reliable</small>
  </div>
</footer>

</body>
</html>
