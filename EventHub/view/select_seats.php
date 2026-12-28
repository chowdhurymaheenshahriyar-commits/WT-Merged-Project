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
$taken = getBookedSeats($event["id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Select Seats | EventHub</title>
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
 <h1>Select Seats</h1>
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
 <div class="container wide">
 <h2><?php echo htmlspecialchars($event["title"]); ?></h2>
 <p>Tk <?php echo number_format($event["price"], 2); ?> per seat. You can choose up to 6 seats.</p>

 <div class="legend">
 <span class="seat">1</span> Free
 <span class="seat selected">1</span> Selected
 <span class="seat taken">1</span> Booked
 </div>

 <div class="seat-grid" id="seatGrid" data-price="<?php echo htmlspecialchars($event["price"]); ?>">
 <?php for ($i = 1; $i <= (int)$event["total_seats"]; $i++): ?>
 <?php if (in_array((string)$i, $taken, true)): ?>
 <span class="seat taken"><?php echo $i; ?></span>
 <?php else: ?>
 <span class="seat" data-seat="<?php echo $i; ?>"><?php echo $i; ?></span>
 <?php endif; ?>
 <?php endfor; ?>
 </div>

 <p>Selected seats: <b id="seatInfo">None</b></p>
 <p>Total: <b id="totalInfo">Tk 0.00</b></p>

 <form id="seatForm" action="../controller/bookingController.php" method="POST">
 <input type="hidden" name="action" value="reserve">
 <input type="hidden" name="event_id" value="<?php echo (int)$event["id"]; ?>">
 <input type="hidden" name="seats" id="seatsInput" value="">
 <span class="error" id="seatError"></span>
 <button type="submit">Continue to Payment</button>
 </form>
 <p class="links"><a href="event_details.php?id=<?php echo (int)$event["id"]; ?>">Back to details</a></p>
 </div>
 </div>

 </div>
 <script src="../js/seats.js"></script>
</body>
</html>
