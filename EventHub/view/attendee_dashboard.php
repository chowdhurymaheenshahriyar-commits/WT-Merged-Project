<?php
session_start();
require_once "../model/bookingModel.php";

// Only a logged-in Attendee can open this page
if (($_SESSION["role"] ?? "") !== "Attendee") {
 header("Location: login.php");
 exit();
}
$user_id = (int)$_SESSION["user_id"];
$stats = getAttendeeStats($user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Attendee Dashboard | EventHub</title>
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
 <h1>Attendee Dashboard</h1>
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
 <div class="cards">
 <div class="card">Available Events: <b><?php echo (int)$stats["available"]; ?></b></div>
 <div class="card">My Bookings: <b><?php echo (int)$stats["bookings"]; ?></b></div>
 <div class="card">Upcoming Bookings: <b><?php echo (int)$stats["upcoming"]; ?></b></div>
 <div class="card">Total Spent: <b>Tk <?php echo number_format($stats["spent"], 2); ?></b></div>
 </div>
 <h2>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"] ?? "Attendee"); ?></h2>
 <p>Browse the events, choose your seats and pay to book your tickets.</p>
 <a class="btn-link" href="attendee_events.php">Browse Events</a>
 </div>

 </div>
</body>
</html>
