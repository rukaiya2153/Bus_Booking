<?php
$conn = new mysqli("localhost", "root", "", "bus_reservation", 3307);
if ($conn->connect_error) {
    die("Database Connection Failed");
}
?>
