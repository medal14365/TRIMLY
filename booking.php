<?php
session_start();

// ✅ Redirect to login if user is not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Get logged-in username
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking - Trimly</title>
<link rel="stylesheet" href="bookingstyle.css">
</head>
<body>
<div class="booking-container">
    <header class="header">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h2>
        <a href="signup.php" class="logout-btn">Logout</a>
    </header>

    <h3>Book Your Appointment</h3>

    <form action="book_process.php" method="POST" class="booking-form">
        <div class="form-group">
            <label for="service">Select Service:</label>
            <select id="service" name="service" required>
                <option value="">-- Choose a service --</option>
                <option value="haircut">Haircut</option>
                <option value="beard_trim">Beard Trim</option>
                <option value="hair_color">Hair Coloring</option>
                <option value="massage">Head Massage</option>
            </select>
        </div>

        <div class="form-group">
            <label for="date">Preferred Date:</label>
            <input type="date" id="date" name="date" required>
        </div>

        <div class="form-group">
            <label for="time">Preferred Time:</label>
            <input type="time" id="time" name="time" required>
        </div>

        <button type="submit" class="submit-btn">Confirm Booking</button>
    </form>
</div>
</body>
</html>
