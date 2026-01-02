<!DOCTYPE html>
<html>
<head>
<title>Bus Reservation</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background:#f5f9ff;
}

.navbar {
  background: linear-gradient(90deg,#0d6efd,#084298);
}

.hero {
  background: linear-gradient(rgba(13,110,253,.85),rgba(13,110,253,.85)),
  url("https://images.unsplash.com/photo-1509749837427-ac94a2553d0e") center/cover;
  color:white;
  padding:80px 0;
}

.card {
  border-radius:15px;
  box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.footer {
  background:#084298;
  color:white;
  padding:20px 0;
}
</style>
</head>

<!-- IMPORTANT LINE -->
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="index.php">Bus Reservation</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
<li class="nav-item"><a class="btn btn-light ms-2" href="login.php">Login</a></li>
<li class="nav-item"><a class="btn btn-warning ms-2" href="register.php">Register</a></li>
</ul>
</div>
</div>
</nav>
