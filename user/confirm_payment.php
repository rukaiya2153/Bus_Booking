<?php
include 'db.php';

/* =========================
   VALIDATE POST DATA
========================= */
$required = ['trip_id','seat_no','amount','name','email','mobile'];

foreach ($required as $field) {
    if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
        die("Missing field: $field");
    }
}

/* =========================
   CLEAN DATA
========================= */
$trip_id = (int) $_POST['trip_id'];
$seat_no = (int) $_POST['seat_no'];
$amount  = (int) $_POST['amount'];

$name   = trim($_POST['name']);
$email  = trim($_POST['email']);
$mobile = trim($_POST['mobile']);

$user_id = 1; // static user

$conn->begin_transaction();

try {

    // 1️⃣ INSERT INTO bookings
    $stmt = $conn->prepare(
        "INSERT INTO bookings (user_id, trip_id, seat_no, booking_date, status)
         VALUES (?, ?, ?, NOW(), 'CONFIRMED')"
    );
    $stmt->bind_param("iii", $user_id, $trip_id, $seat_no);
    $stmt->execute();
    $booking_id = $stmt->insert_id;
    $stmt->close();

    // 2️⃣ INSERT INTO user_details  ✅ THIS IS WHAT YOU WANT
    $stmt = $conn->prepare(
        "INSERT INTO user_details (booking_id, name, email, mobile)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("isss", $booking_id, $name, $email, $mobile);
    $stmt->execute();
    $stmt->close();

    // 3️⃣ INSERT INTO payments
    $stmt = $conn->prepare(
        "INSERT INTO payments
        (booking_id, amount, payment_method, payment_status, payment_date)
        VALUES (?, ?, 'QR-UPI', 'SUCCESS', NOW())"
    );
    $stmt->bind_param("ii", $booking_id, $amount);
    $stmt->execute();
    $stmt->close();

    $conn->commit();

    header("Location: success.php?booking_id=$booking_id");
    exit;

} catch (Exception $e) {

    $conn->rollback();
    echo "Error: " . $e->getMessage();
}
