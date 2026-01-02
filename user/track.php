<?php
include 'db.php';

$data = null;

if (isset($_GET['booking_id'])) {
    $id = (int) $_GET['booking_id'];

    $q = $conn->query("
        SELECT 
            bookings.*, 
            user_details.name, 
            user_details.email, 
            user_details.mobile,
            routes.source, 
            routes.destination
        FROM bookings
        JOIN user_details ON bookings.id = user_details.booking_id
        JOIN trips ON bookings.trip_id = trips.id
        JOIN routes ON trips.route_id = routes.id
        WHERE bookings.id = $id
    ");

    if ($q && $q->num_rows) {
        $data = $q->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Track Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  #map { height: 320px; }
</style>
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

  <div class="card shadow-lg" style="max-width:600px; width:100%;">
    <div class="card-body">

      <h4 class="text-center mb-3">Booking Tracking</h4>

      <!-- TRACK FORM -->
      <form class="mb-3">
        <input type="number" name="booking_id" class="form-control mb-2"
               placeholder="Enter Booking ID" required>
        <button class="btn btn-dark w-100">Track</button>
      </form>

      <?php if ($data) { ?>
        <hr>

        <p><b>Name:</b> <?= htmlspecialchars($data['name']) ?></p>
        <p><b>Mobile:</b> <?= htmlspecialchars($data['mobile']) ?></p>
        <p><b>Route:</b> <?= htmlspecialchars($data['source']) ?> → <?= htmlspecialchars($data['destination']) ?></p>
        <p><b>Seat:</b> <?= (int)$data['seat_no'] ?></p>
        <p><b>Status:</b> <?= htmlspecialchars($data['status']) ?></p>

        <div id="map" class="mt-3"></div>

        <script>
          function initMap(){
            const map = new google.maps.Map(document.getElementById("map"), {
              zoom: 7,
              center: { lat: 23.0225, lng: 72.5714 }
            });

            const directionsService = new google.maps.DirectionsService();
            const directionsRenderer = new google.maps.DirectionsRenderer({ map });

            directionsService.route({
              origin: "<?= addslashes($data['source']) ?>",
              destination: "<?= addslashes($data['destination']) ?>",
              travelMode: 'DRIVING'
            }, (res, status) => {
              if (status === 'OK') {
                directionsRenderer.setDirections(res);
              }
            });
          }
        </script>

        <script async
          src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap">
        </script>
      <?php } ?>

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
