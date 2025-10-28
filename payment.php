
<?php
session_start();
include 'db_connect.php'; // make sure this points to your DB connection

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'];
    $gcash_number = $_POST['gcash_number'] ?? '';
    $amount = $_POST['amount'];

    // ✅ Check if file was uploaded
    if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === 0) {
        $target_dir = "uploads/receipts/";
        $file_name = basename($_FILES['receipt']['name']);
        $target_file = $target_dir . time() . "_" . $file_name;

        // move file to uploads/receipts/
        if (move_uploaded_file($_FILES['receipt']['tmp_name'], $target_file)) {

            // ✅ Save to database
            $stmt = $conn->prepare("INSERT INTO payments (booking_id, gcash_number, amount, receipt_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isds", $booking_id, $gcash_number, $amount, $target_file);

            if ($stmt->execute()) {
                echo "<script>alert('Payment uploaded successfully!'); window.location.href='booking.php';</script>";
            } else {
                echo "Database error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "❌ Error uploading file. Check folder permissions.";
        }
    } else {
        echo "❌ No file uploaded or upload error.";
    }
}

$booking_id = $_GET['booking_id'] ?? 0;
$price = $_GET['price'] ?? 0;

if ($booking_id <= 0) {
    die("No booking ID received.");
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GCash Payment - Trimly</title>
<link rel="stylesheet" href="payment.css">
<style>
.payment-container {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 40px;
    border-radius: 20px;
    width: 400px;
    text-align: center;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    margin: 50px auto;
}
.payment-container h2 {
    color: #ffd700;
    margin-bottom: 20px;
}
.qr-img {
    width: 250px;
    height: 370px;
    border-radius: 15px;
    margin: 15px 0;
}
.note {
    color: #ccc;
    font-size: 0.9rem;
    margin-top: 15px;
}
</style>
</head>
<body>
<div class="payment-container">
    <h2>Pay with GCash</h2>
    <p>Scan this QR code to pay for your booking.</p>

    <!-- 🟦 Replace qr.png with your saved QR image -->
    <img src="assets/images/1761325268670.jpg" alt="GCash QR Code" class="qr-img">

    <p class="note">After payment, please show your proof of payment at the barbershop.</p>
</div>
</body>
</html>
<!-- inside payment.php -->
<form action="process_payment.php" method="POST" enctype="multipart/form-data" class="payment-form">
  <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking_id); ?>">
  <input type="hidden" name="amount" value="<?php echo htmlspecialchars($price); ?>">
  <label>Upload proof (GCash screenshot)</label>
  <input type="file" name="receipt" accept="image/*" required>
  <label>GCash number (optional)</label>
  <input type="text" name="gcash_number" placeholder="09XXXXXXXXX">
  <button type="submit" class="btn-primary">Upload Proof / I've Paid</button>
</form>
