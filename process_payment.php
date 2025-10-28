<?php
session_start();
include __DIR__ . '/db_connect.php';
if (!isset($_SESSION['logged_in'])) { header("Location: login.php"); exit(); }

$username = $_SESSION['username'];
$booking_id = intval($_POST['booking_id'] ?? 0);
$amount = floatval($_POST['amount'] ?? 0);
$gcash_number = $conn->real_escape_string(trim($_POST['gcash_number'] ?? ''));

if ($booking_id <= 0) {
    die("Invalid booking.");
}

// handle file upload
if (!empty($_FILES['receipt']) && $_FILES['receipt']['error'] == 0) {
    $uploadDir = __DIR__ . '/uploads/receipts/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $origName = basename($_FILES['receipt']['name']);
    $ext = pathinfo($origName, PATHINFO_EXTENSION);
    $newName = 'receipt_' . time() . '_' . rand(1000,9999) . '.' . $ext;
    $target = $uploadDir . $newName;

    // basic validation (size/type) - adapt as needed
    $maxSize = 5 * 1024 * 1024; // 5MB
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if ($_FILES['receipt']['size'] > $maxSize) {
        die("File too large.");
    }
    if (!in_array(strtolower($ext), $allowed)) {
        die("Invalid file type.");
    }

    if (!move_uploaded_file($_FILES['receipt']['tmp_name'], $target)) {
        die("Upload failed.");
    }

    // store relative path
    $receipt_path = 'uploads/receipts/' . $newName;

    // insert payment record
    $stmt = $conn->prepare("INSERT INTO payments (booking_id, username, amount, gcash_number, receipt_path, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("isdss", $booking_id, $username, $amount, $gcash_number, $receipt_path);
    if ($stmt->execute()) {
        // mark booking as pending_payment
        $conn->query("UPDATE bookings SET status='pending_payment' WHERE booking_id=" . intval($booking_id));

        echo "Proof uploaded. Waiting for admin confirmation.";
        // optionally redirect to a styled confirmation page:
        header("Location: booking.php?msg=payment_uploaded");
        exit();
    } else {
        echo "DB error: " . $conn->error;
    }
} else {
    die("No file uploaded.");
}
?>
