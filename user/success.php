<!DOCTYPE html>
<html>
<head>
<title>Success</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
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


<!-- ===== CENTER CONTENT ===== -->
<main class="flex-grow-1 d-flex justify-content-center align-items-center">

  <div class="card shadow-lg text-center" style="max-width:400px; width:100%;">
    <div class="card-body">

      <h3 class="text-success mb-3">Booking Confirmed</h3>

      <p class="mb-1">Your Booking ID</p>
      <h4 class="fw-bold mb-3">
        <?= htmlspecialchars($_GET['booking_id'] ?? '') ?>
      </h4>

      <a href="track.php" class="btn btn-primary w-100">
        Track Booking
      </a>

    </div>
  </div>

</main>


<!-- ===== FOOTER (FULL WIDTH + STICKY) ===== -->
<footer class="bg-primary text-white py-3 mt-auto">
  <div class="container-fluid text-center">
    <p class="mb-1">@2025 MCA Bus Reservation System</p>
    <small>Safe • Fast • Reliable</small>
  </div>
</footer>
</body>
</html>
