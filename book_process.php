<?php
session_start();
include('db_connect.php'); // make sure this file exists and connects properly

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['username'];
    $service = $_POST['service'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Simple pricing based on service
    $prices = [
        'haircut' => 200,
        'beard_trim' => 150,
        'hair_color' => 350,
        'massage' => 250
    ];

    $price = isset($prices[$service]) ? $prices[$service] : 0;

    // ✅ Insert the booking into the database
    $sql = "INSERT INTO bookings (username, service, date, time, price) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssd", $username, $service, $date, $time, $price);

    if ($stmt->execute()) {
        // ✅ Get the booking ID from the inserted record
        $booking_id = $conn->insert_id;

        // ✅ Redirect to payment page with booking ID and price
        $redirectUrl = "payment.php?booking_id=" . urlencode($booking_id) . "&price=" . urlencode($price);

        // ✅ Styled success message
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width,initial-scale=1">
            <title>Booking Confirmed</title>
            <link rel="stylesheet" href="book_process.css">
            <meta http-equiv="refresh" content="2.5;url=' . htmlspecialchars($redirectUrl) . '">
        </head>
        <body>
            <div class="process-card">
                <div class="process-success">✅ Booking Saved</div>
                <h1>Booking Confirmed</h1>
                <p>Your booking has been saved successfully. You’ll be redirected to the payment page shortly.</p>
                <div class="process-actions">
                    <a class="btn-primary" href="' . htmlspecialchars($redirectUrl) . '">Go to Payment Now</a>
                    <a class="btn-secondary" href="booking.php">Back to Booking</a>
                </div>
                <small>If you are not redirected automatically, click "Go to Payment Now".</small>
            </div>
        </body>
        </html>';
        exit();
    } else {
        // ❌ Styled error message
        $err = htmlspecialchars($conn->error);
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width,initial-scale=1">
            <title>Booking Error</title>
            <link rel="stylesheet" href="book_process.css">
        </head>
        <body>
            <div class="process-card">
                <div class="process-error">❌ Error</div>
                <h1>Booking Failed</h1>
                <p>There was an issue saving your booking. Please try again later.</p>
                <small>Error details: ' . $err . '</small>
                <div class="process-actions">
                    <a class="btn-secondary" href="booking.php">Return to Booking</a>
                </div>
            </div>
        </body>
        </html>';
    }

    $stmt->close();
    $conn->close();
}
?>
