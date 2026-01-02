<?php
// user_details.php (AFTER PAYMENT)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$trip_id = $_POST['trip_id'];
$seat_no = $_POST['seat_no'];
$amount  = $_POST['amount'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Passenger Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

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

  <div class="card shadow-lg" style="max-width:500px; width:100%;">
    <div class="card-body">

      <h4 class="text-center mb-4">Passenger Details</h4>

      <form action="confirm_payment.php" method="POST">

        <input type="hidden" name="trip_id" value="<?= $trip_id ?>">
        <input type="hidden" name="seat_no" value="<?= $seat_no ?>">
        <input type="hidden" name="amount" value="<?= $amount ?>">

        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-4">
          <label class="form-label">Mobile</label>
          <input type="text" name="mobile" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">
          Confirm Booking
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
