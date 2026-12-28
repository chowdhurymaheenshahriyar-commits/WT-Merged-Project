<?php
session_start();
require_once "../model/eventModel.php";

// Only a logged-in Organizer can open this page
if (($_SESSION["role"] ?? "") !== "Organizer") {
 header("Location: login.php");
 exit();
}
$organizer_id = (int)$_SESSION["user_id"];
$stats = getOrganizerStats($organizer_id);
$summary = getSalesSummary($organizer_id);
$bookings = getOrganizerBookings($organizer_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Bookings &amp; Sales | EventHub</title>
 <link rel="stylesheet" href="../css/organizer.css">
</head>
<body>
 <div class="layout">

 <div class="sidebar">
 <h2>EventHub</h2>
 <a href="organizer_dashboard.php">Dashboard</a>
 <a href="my_events.php">My Events</a>
 <a href="create_event.php">Create Event</a>
 <a href="bookings.php">Bookings &amp; Sales</a>
 <a href="profile.php">My Profile</a>
 <a href="../controller/authController.php?action=logout">Logout</a>
 </div>

 <div class="main">
 <h1>Bookings &amp; Sales</h1>

 <div class="cards">
 <div class="card">Total Bookings: <b><?php echo (int)$stats["bookings"]; ?></b></div>
 <div class="card">Total Sales: <b>Tk <?php echo number_format($stats["sales"], 2); ?></b></div>
 </div>

 <h2>Sales Summary</h2>
 <table>
 <tr><th>Event</th><th>Tickets Sold</th><th>Sales</th></tr>
 <?php foreach ($summary as $s): ?>
 <tr>
 <td><?php echo htmlspecialchars($s["title"]); ?></td>
 <td><?php echo (int)$s["tickets"]; ?></td>
 <td>Tk <?php echo number_format($s["sales"], 2); ?></td>
 </tr>
 <?php endforeach; ?>
 </table>

 <h2>All Bookings</h2>
 <table>
 <tr><th>Booking ID</th><th>Event</th><th>Attendee</th><th>Seats</th><th>Amount</th><th>Date</th></tr>
 <?php foreach ($bookings as $b): ?>
 <tr>
 <td><?php echo (int)$b["id"]; ?></td>
 <td><?php echo htmlspecialchars($b["title"]); ?></td>
 <td><?php echo htmlspecialchars($b["attendee"]); ?></td>
 <td><?php echo (int)$b["seats"]; ?></td>
 <td>Tk <?php echo number_format($b["amount"], 2); ?></td>
 <td><?php echo htmlspecialchars($b["booking_date"]); ?></td>
 </tr>
 <?php endforeach; ?>
 </table>
 </div>

 </div>
</body>
</html>
