<?php
session_start();
include "connect.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];

// Get user info
$user_query = "SELECT * FROM users WHERE id = ?";
$user_result = executeQuery($user_query, [$user_id]);
$user = $user_result['result']->fetch_assoc();

// Get all bookings
$bookings_query = "SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC";
$bookings_result = executeQuery($bookings_query, [$user_id]);

// Get payment statistics
$stats_query = "SELECT 
                    COUNT(*) as total_bookings,
                    SUM(total_price) as total_spent,
                    COUNT(CASE WHEN status='Completed' THEN 1 END) as completed
                FROM bookings WHERE user_id = ?";
$stats_result = executeQuery($stats_query, [$user_id]);
$stats = $stats_result['result']->fetch_assoc();

// Cancel booking
if (isset($_POST['cancel_booking'])) {
    $booking_id = $_POST['booking_id'];
    $update_query = "UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ?";
    executeQuery($update_query, [$booking_id, $user_id]);
    header("Location: profile.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | NE Hotel</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding-top: 80px;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }
        
        .profile-header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .profile-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .info-card {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #8b6f47;
        }
        .info-card h3 {
            color: #666;
            font-size: 13px;
            margin-bottom: 10px;
        }
        .info-card p {
            font-size: 18px;
            font-weight: bold;
            color: #8b6f47;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-box h4 {
            color: #666;
            margin-bottom: 10px;
        }
        .stat-box .number {
            font-size: 32px;
            font-weight: bold;
            color: #8b6f47;
        }
        
        .bookings-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .bookings-section h2 {
            color: #8b6f47;
            margin-bottom: 20px;
            border-bottom: 2px solid #8b6f47;
            padding-bottom: 10px;
        }
        
        .booking-item {
            background: #f9f9f9;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            border-left: 4px solid #4CAF50;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .booking-item.cancelled {
            border-left-color: #dc3545;
            opacity: 0.6;
        }
        .booking-item.pending {
            border-left-color: #ffc107;
        }
        .booking-details {
            flex-grow: 1;
        }
        .booking-details h4 {
            color: #8b6f47;
            margin-bottom: 5px;
        }
        .booking-details p {
            font-size: 13px;
            color: #666;
            margin: 3px 0;
        }
        .booking-status {
            background: #4CAF50;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            margin: 0 10px;
        }
        .booking-status.pending {
            background: #ffc107;
            color: #333;
        }
        .booking-status.cancelled {
            background: #dc3545;
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
        }
        .btn-primary {
            background: #8b6f47;
            color: white;
        }
        .btn-primary:hover {
            background: #6b5436;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        
        .empty-message {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .footer {
            background: #8b6f47;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <!-- ================= NAVBAR ================= -->
    <div class="navbar">

        <div class="logo">
            <h2>NE Hotel</h2>
        </div>

        <div class="menu">
            <a href="dashboard.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="menu.php">Menu</a>
            <a href="order.php">Order</a>
            <a href="gallery.php">Gallery</a>
            <a href="contact.php">Contact Us</a>
        </div>

        <div class="auth">
            <span>Hello, <?php echo htmlspecialchars($fullname); ?></span>
            <a href="logout.php">Logout</a>
        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="container">
        
        <!-- PROFILE HEADER -->
        <div class="profile-header">
            <h1>👤 My Profile</h1>
            <div class="profile-info" style="margin-top: 20px;">
                <div class="info-card">
                    <h3>Full Name</h3>
                    <p><?php echo htmlspecialchars($user['fullname']); ?></p>
                </div>
                <div class="info-card">
                    <h3>Email</h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <div class="info-card">
                    <h3>Phone</h3>
                    <p><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                </div>
                <div class="info-card">
                    <h3>Member Since</h3>
                    <p><?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
                </div>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="stats">
            <div class="stat-box">
                <h4>📦 Total Bookings</h4>
                <div class="number"><?php echo $stats['total_bookings']; ?></div>
            </div>
            <div class="stat-box">
                <h4>✅ Completed</h4>
                <div class="number"><?php echo $stats['completed']; ?></div>
            </div>
            <div class="stat-box">
                <h4>💰 Total Spent</h4>
                <div class="number">$<?php echo number_format($stats['total_spent'] ?? 0, 2); ?></div>
            </div>
        </div>

        <!-- BOOKINGS -->
        <div class="bookings-section">
            <h2>📋 My Bookings</h2>
            
            <?php if ($bookings_result['success'] && $bookings_result['result']->num_rows > 0): ?>
                <?php while ($booking = $bookings_result['result']->fetch_assoc()): ?>
                    <div class="booking-item <?php echo strtolower($booking['status']); ?>">
                        <div class="booking-details">
                            <h4><?php echo htmlspecialchars($booking['item_name']); ?></h4>
                            <p>📅 Date: <?php echo $booking['booking_date']; ?></p>
                            <p>📊 Quantity: <?php echo $booking['quantity']; ?></p>
                            <p>💵 Total: $<?php echo number_format($booking['total_price'], 2); ?></p>
                            <?php if ($booking['notes']): ?>
                                <p>📝 Notes: <?php echo htmlspecialchars($booking['notes']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="booking-status <?php echo strtolower($booking['status']); ?>">
                            <?php echo $booking['status']; ?>
                        </div>
                        <div class="actions">
                            <?php if ($booking['status'] == 'Pending'): ?>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Cancel this booking?');">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                    <button type="submit" name="cancel_booking" class="btn btn-danger">Cancel</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-message">
                    <p>📭 No bookings yet. <a href="dashboard.php">Start booking now!</a></p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- ================= FOOTER ================= -->
    <div class="footer">

        <div class="footer-container">

            <div>
                <h3>NE Hotel</h3>
                <p>Your comfort, our priority.</p>
            </div>

            <div>
                <h4>Quick Links</h4>
                <a href="dashboard.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="menu.php">Menu</a>
                <a href="order.php">Order</a>
                <a href="gallery.php">Gallery</a>
                <a href="contact.php">Contact Us</a>
            </div>

            <div>
                <h4>Contact</h4>
                <p>Email: info@nehotel.com</p>
                <p>Phone: +250 780 581 260</p>
                <div style="margin-top:15px;">
                    <p style="margin:5px 0; font-size:14px;"><strong>Follow Us:</strong></p>
                    <a href="https://x.com/ntongesten" target="_blank" style="color:#ddd; text-decoration:none; display:inline-block; margin:5px 5px 5px 0;">𝕏 Twitter</a>
                    <a href="https://www.facebook.com/erickseniz" target="_blank" style="color:#ddd; text-decoration:none; display:inline-block; margin:5px 5px;">📘 Facebook</a>
                    <a href="https://wa.me/250780581260" target="_blank" style="color:#ddd; text-decoration:none; display:inline-block; margin:5px 0;">📱 WhatsApp</a>
                </div>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div style="text-align:center; margin-top:20px; padding-top:15px; border-top:1px solid #444; color:#ddd;">
            © <?php echo date("Y"); ?> NE Hotel. All Rights Reserved.
        </div>

    </div>

    <script src="active-nav.js"></script>

    <?php include "includes/footer.php"; ?>

