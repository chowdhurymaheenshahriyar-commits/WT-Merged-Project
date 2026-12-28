<?php
session_start();
require_once "../model/bookingModel.php";

// Only a logged-in Attendee can open this page
if (($_SESSION["role"] ?? "") !== "Attendee") {
 header("Location: login.php");
 exit();
}
$user_id = (int)$_SESSION["user_id"];
$pending = $_SESSION["pending"] ?? null;
if (!$pending) {
 $_SESSION["errors"] = ["Please select your seats first."];
 header("Location: attendee_events.php");
 exit();
}
$event = getOpenEventById((int)$pending["event_id"]);
if (!$event) {
 unset($_SESSION["pending"]);
 $_SESSION["errors"] = ["This event is no longer available."];
 header("Location: attendee_events.php");
 exit();
}
$total = (float)$event["price"] * count($pending["seats"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Payment | EventHub</title>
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
 <h1>Payment</h1>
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
 <h2>Booking Summary</h2>
 <p><b>Event:</b> <?php echo htmlspecialchars($event["title"]); ?></p>
 <p><b>Venue:</b> <?php echo htmlspecialchars($event["venue"]); ?></p>
 <p><b>Date:</b> <?php echo htmlspecialchars($event["event_date"]); ?></p>
 <p><b>Seats:</b> <?php echo htmlspecialchars(implode(", ", $pending["seats"])); ?></p>
 <p><b>Total:</b> Tk <?php echo number_format($total, 2); ?></p>
 <hr>

 <form id="paymentForm" action="../controller/bookingController.php" method="POST" novalidate>
 <input type="hidden" name="action" value="pay">
 <div class="form-group">
 <label for="method">Payment Method</label>
 <select id="method" name="method" required>
 <option value="" disabled selected hidden>Select</option>
 <option value="bKash">bKash</option>
 <option value="Nagad">Nagad</option>
 <option value="Card">Card</option>
 </select>
 <span class="error" id="methodError"></span>
 </div>
 <div class="form-group">
 <label for="account" id="accountLabel">Mobile / Card Number</label>
 <input type="text" id="account" name="account" placeholder="Choose a method first">
 <span class="error" id="accountError"></span>
 </div>
 <button type="submit">Pay Tk <?php echo number_format($total, 2); ?></button>
 </form>
 <p class="links">
 <a href="select_seats.php?id=<?php echo (int)$event["id"]; ?>">Change seats</a> |
 <a href="attendee_events.php">Cancel</a>
 </p>
 </div>
 </div>

 </div>
 <script src="../js/payment.js"></script>
</body>
</html>
