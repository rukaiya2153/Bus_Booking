<?php
$conn = new mysqli("localhost", "root", "", "bus_reservation", 3307);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
