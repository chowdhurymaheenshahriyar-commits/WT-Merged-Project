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
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Organizer Dashboard | EventHub</title>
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
 <h1>Organizer Dashboard</h1>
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
 <div class="card">My Events: <b><?php echo (int)$stats["events"]; ?></b></div>
 <div class="card">Pending Events: <b><?php echo (int)$stats["pending"]; ?></b></div>
 <div class="card">Total Bookings: <b><?php echo (int)$stats["bookings"]; ?></b></div>
 <div class="card">Total Sales: <b>Tk <?php echo number_format($stats["sales"], 2); ?></b></div>
 </div>
 <h2>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"] ?? "Organizer"); ?></h2>
 <p>Use the menu to create events, manage your events and see your sales.</p>
 </div>

 </div>
</body>
</html>
