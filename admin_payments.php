<?php
session_start();
include __DIR__ . '/db_connect.php';

// ✅ Simple admin session check (replace this later with proper admin login)
$is_admin = true; // change to your admin check logic
if (!$is_admin) {
    header("Location: login.php");
    exit();
}

// Handle confirmation or rejection
if (isset($_GET['action']) && isset($_GET['id'])) {
    $payment_id = intval($_GET['id']);
    $action = $_GET['action'];

    // Get related booking_id
    $stmt = $conn->prepare("SELECT booking_id FROM payments WHERE id = ?");
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();
    $booking_id = $payment['booking_id'] ?? null;

    if ($booking_id) {
        if ($action === 'confirm') {
            $conn->query("UPDATE payments SET status='confirmed', confirmed_at=NOW(), admin_note='Approved' WHERE id=$payment_id");
            $conn->query("UPDATE bookings SET status='paid' WHERE id=$booking_id");
        } elseif ($action === 'reject') {
            $conn->query("UPDATE payments SET status='rejected', admin_note='Rejected by admin' WHERE id=$payment_id");
            $conn->query("UPDATE bookings SET status='pending' WHERE id=$booking_id");
        }
    }

    header("Location: admin_payments.php");
    exit();
}

// Fetch all payments
$query = "SELECT p.*, b.service, b.date, b.time, b.price 
          FROM payments p
          JOIN bookings b ON p.booking_id = b.id
          ORDER BY p.created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Payment Verification | Trimly</title>
<link rel="stylesheet" href="bookingstyle.css">
<style>
body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
    color: #fff;
    padding: 30px;
}
h2 {
    color: #ffd700;
    margin-bottom: 20px;
}
.table-container {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
th {
    color: #ffd700;
}
tr:hover {
    background: rgba(255,255,255,0.05);
}
img.receipt {
    width: 100px;
    border-radius: 10px;
    transition: transform 0.2s ease;
}
img.receipt:hover {
    transform: scale(2.5);
}
.status {
    padding: 6px 12px;
    border-radius: 8px;
    font-weight: 600;
}
.pending { background: orange; color: #000; }
.confirmed { background: #4caf50; color: #fff; }
.rejected { background: #ff4d4d; color: #fff; }
.action-btn {
    border: none;
    padding: 8px 12px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}
.confirm-btn {
    background: #4caf50;
    color: #fff;
}
.reject-btn {
    background: #ff4d4d;
    color: #fff;
}
</style>
</head>
<body>
    <h2>💳 Payment Verification Dashboard</h2>
    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Amount</th>
                <th>Receipt</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['service']); ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['time']; ?></td>
                    <td>₱<?php echo number_format($row['amount'], 2); ?></td>
                    <td>
                        <?php if (!empty($row['receipt_path'])): ?>
                            <a href="<?php echo $row['receipt_path']; ?>" target="_blank">
                                <img src="<?php echo $row['receipt_path']; ?>" class="receipt" alt="Proof">
                            </a>
                        <?php else: ?>
                            <i>No proof</i>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="status <?php echo strtolower($row['status']); ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($row['status'] === 'pending'): ?>
                            <a href="?action=confirm&id=<?php echo $row['id']; ?>">
                                <button class="action-btn confirm-btn">✅ Confirm</button>
                            </a>
                            <a href="?action=reject&id=<?php echo $row['id']; ?>">
                                <button class="action-btn reject-btn">❌ Reject</button>
                            </a>
                        <?php else: ?>
                            <em>No actions</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
