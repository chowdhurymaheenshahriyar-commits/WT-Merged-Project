<?php
session_start();
require_once "../model/bookingModel.php";

// Only a logged-in Attendee can open this page
if (($_SESSION["role"] ?? "") !== "Attendee") {
 header("Location: login.php");
 exit();
}
$user_id = (int)$_SESSION["user_id"];
$bookings = getMyBookings($user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>My Bookings | EventHub</title>
 <link rel="stylesheet" href="../css/attendee.css">
</head>
<body>
 <div class="layout">
 <div class="sidebar">
 <h2>EventHub</h2>
 <a href="attendee_dashboard.php">Dashboard</a>
 <a href="attendee_events.php">Browse Events</a>
 <a href="my_bookings.php">My Bookings</a>
 <a href="profile.php">My Profile</a>
 <a href="../controller/authController.php?action=logout">Logout</a>
 </div>

 <div class="main">
 <h1>My Bookings</h1>
<?php
if (isset($_SESSION["errors"])) {
 foreach ($_SESSION["errors"] as $error) {
 echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>";
 }
 unset($_SESSION["errors"]);
}
if (isset($_SESSION["success"])) {
 echo "<p style='color:green;'>" . htmlspecialchars($_SESSION["success"]) . "</p>";
 unset($_SESSION["success"]);
}
?>
 <table>
 <tr>
 <th>ID</th><th>Event</th><th>Venue</th><th>Event Date</th>
 <th>Seats</th><th>Amount</th><th>Payment</th><th>Booked On</th>
 </tr>
 <?php foreach ($bookings as $b): ?>
 <tr>
 <td><?php echo (int)$b["id"]; ?></td>
 <td><?php echo htmlspecialchars($b["title"]); ?></td>
 <td><?php echo htmlspecialchars($b["venue"]); ?></td>
 <td><?php echo htmlspecialchars($b["event_date"]); ?></td>
 <td><?php echo htmlspecialchars($b["seat_list"]); ?></td>
 <td>Tk <?php echo number_format($b["amount"], 2); ?></td>
 <td><?php echo htmlspecialchars($b["method"]); ?></td>
 <td><?php echo htmlspecialchars($b["booking_date"]); ?></td>
 </tr>
 <?php endforeach; ?>
 </table>
 <?php if (empty($bookings)): ?>
 <p>You have no bookings yet. <a href="attendee_events.php">Browse events</a></p>
 <?php endif; ?>
 </div>

 </div>
</body>
</html>
