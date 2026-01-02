<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Bus Reservation</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ===== HERO BACKGROUND ===== */
.hero {
    min-height: 90vh;
    background: linear-gradient(
        rgba(0,0,0,0.6),
        rgba(0,0,0,0.6)
    ),
    url('images/homepage.jpg') center/cover no-repeat;
    display: flex;
    flex-direction: column;
}

/* ===== SEARCH CARD ===== */
.search-card {
    background: #ffffff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

/* ===== FOOTER ===== */
footer {
    background: #0d6efd;
    color: #fff;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Bus Reservation</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Seat Selection</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="track.php">Track Booking</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<div class="hero pt-5">
  <div class="container my-auto">

    <div class="row justify-content-center">
      <div class="col-md-9 col-lg-7">

        <div class="search-card mt-5">

          <h2 class="text-center mb-4 fw-bold">
            Book Your Bus Ticket
          </h2>

          <form action="search.php" method="GET" class="row g-3">

            <!-- FROM -->
            <div class="col-md-4">
              <label class="form-label">From</label>
              <select name="source" class="form-select" required>
                <option value="">Select Source</option>
                <?php
                $r = $conn->query("SELECT DISTINCT source FROM routes");
                while($row = $r->fetch_assoc()){
                  echo "<option>{$row['source']}</option>";
                }
                ?>
              </select>
            </div>

            <!-- TO -->
            <div class="col-md-4">
              <label class="form-label">To</label>
              <select name="destination" class="form-select" required>
                <option value="">Select Destination</option>
                <?php
                $r = $conn->query("SELECT DISTINCT destination FROM routes");
                while($row = $r->fetch_assoc()){
                  echo "<option>{$row['destination']}</option>";
                }
                ?>
              </select>
            </div>

            <!-- DATE -->
            <div class="col-md-4">
              <label class="form-label">Travel Date</label>
              <input type="date" name="travel_date" class="form-control" required>
            </div>

            <!-- BUTTON -->
            <div class="col-12 text-center mt-3">
              <button class="btn btn-primary px-5 py-2">
                Search Buses
              </button>
            </div>

          </form>

        </div>

      </div>
    </div>

  </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="py-3 text-center">
  <div class="container">
    <p class="mb-1">@2025 MCA Bus Reservation System</p>
    <small>Safe • Fast • Reliable</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
