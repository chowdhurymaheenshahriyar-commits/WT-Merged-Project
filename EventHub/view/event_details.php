<?php
session_start();
require_once "../model/bookingModel.php";

// Only a logged-in Attendee can open this page
if (($_SESSION["role"] ?? "") !== "Attendee") {
 header("Location: login.php");
 exit();
}
$user_id = (int)$_SESSION["user_id"];
$event = getOpenEventById((int)($_GET["id"] ?? 0));
if (!$event) {
 $_SESSION["errors"] = ["Event not found or no longer available."];
 header("Location: attendee_events.php");
 exit();
}
$left = (int)$event["total_seats"] - count(getBookedSeats($event["id"]));
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Event Details | EventHub</title>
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
 <h1>Event Details</h1>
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
 <div class="container">
 <h2><?php echo htmlspecialchars($event["title"]); ?></h2>
 <p class="tag"><?php echo htmlspecialchars($event["category"]); ?></p>
 <p><b>Venue:</b> <?php echo htmlspecialchars($event["venue"]); ?></p>
 <p><b>Date:</b> <?php echo htmlspecialchars($event["event_date"]); ?></p>
 <p><b>Organizer:</b> <?php echo htmlspecialchars($event["organizer_name"]); ?></p>
 <p><b>Seat Type:</b> <?php echo htmlspecialchars($event["seat_type"]); ?></p>
 <p><b>Price:</b> Tk <?php echo number_format($event["price"], 2); ?> per seat</p>
 <p><b>Seats Left:</b> <?php echo $left; ?> of <?php echo (int)$event["total_seats"]; ?></p>
 <?php if ($left > 0): ?>
 <a class="btn-link" href="select_seats.php?id=<?php echo (int)$event["id"]; ?>">Select Seats</a>
 <?php else: ?>
 <p style="color:red;"><b>Sold out</b></p>
 <?php endif; ?>
 <p class="links"><a href="attendee_events.php">Back to events</a></p>
 </div>
 </div>

 </div>
</body>
</html>
