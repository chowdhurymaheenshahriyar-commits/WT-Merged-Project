<?php
session_start();
require_once "../model/bookingModel.php";

// Only a logged-in Attendee can open this page
if (($_SESSION["role"] ?? "") !== "Attendee") {
 header("Location: login.php");
 exit();
}
$user_id = (int)$_SESSION["user_id"];
$events = getOpenEvents();
$categories = getEventCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Browse Events | EventHub</title>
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
 <h1>Browse Events</h1>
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
 <div class="filters">
 <button type="button" class="time-btn active" data-range="all">All</button>
 <button type="button" class="time-btn" data-range="week">This Week</button>
 <button type="button" class="time-btn" data-range="month">This Month</button>
 <select id="categoryFilter">
 <option value="all">All Categories</option>
 <?php foreach ($categories as $c): ?>
 <option value="<?php echo htmlspecialchars($c); ?>"><?php echo htmlspecialchars($c); ?></option>
 <?php endforeach; ?>
 </select>
 </div>

 <div class="event-list">
 <?php foreach ($events as $e): ?>
 <div class="event-card" data-date="<?php echo htmlspecialchars($e["event_date"]); ?>" data-category="<?php echo htmlspecialchars($e["category"]); ?>">
 <h3><?php echo htmlspecialchars($e["title"]); ?></h3>
 <p class="tag"><?php echo htmlspecialchars($e["category"]); ?></p>
 <p>Venue: <?php echo htmlspecialchars($e["venue"]); ?></p>
 <p>Date: <?php echo htmlspecialchars($e["event_date"]); ?></p>
 <p>Price: <b>Tk <?php echo number_format($e["price"], 2); ?></b></p>
 <a class="btn-link" href="event_details.php?id=<?php echo (int)$e["id"]; ?>">View Details</a>
 </div>
 <?php endforeach; ?>
 </div>
 <p id="noResult" style="display:none;">No events match your filter.</p>
 <?php if (empty($events)): ?>
 <p>No upcoming events yet. Please check again later.</p>
 <?php endif; ?>
 </div>

 </div>
 <script src="../js/events_filter.js"></script>
</body>
</html>
