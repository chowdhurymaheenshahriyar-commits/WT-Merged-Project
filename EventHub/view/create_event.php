<?php
session_start();
require_once "../model/eventModel.php";

// Only a logged-in Organizer can open this page
if (($_SESSION["role"] ?? "") !== "Organizer") {
 header("Location: login.php");
 exit();
}
$organizer_id = (int)$_SESSION["user_id"];

// Edit mode: the page is opened as create_event.php?edit=ID
$edit = null;
if (isset($_GET["edit"])) {
 $edit = getEventById((int)$_GET["edit"], $organizer_id);
}
$categories = getCategoryNames();
$venues = getVenues();
$seatTypes = getSeatTypes();
$cat = $edit["category"] ?? "";
$ven = $edit["venue"] ?? "";
$seat = $edit["seat_type"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Create Event | EventHub</title>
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
 <h1><?php echo $edit ? "Edit Event" : "Create Event"; ?></h1>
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
 <form id="eventForm" action="../controller/organizerController.php" method="POST" novalidate>
 <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'create'; ?>">
 <?php if ($edit): ?>
 <input type="hidden" name="id" value="<?php echo (int)$edit["id"]; ?>">
 <?php endif; ?>

 <div class="form-group">
 <label for="title">Event Title</label>
 <input type="text" id="title" name="title" placeholder="Enter event title"
 value="<?php echo htmlspecialchars($edit["title"] ?? ""); ?>">
 <span class="error" id="titleError"></span>
 </div>

 <div class="form-group">
 <label for="category">Category</label>
 <select id="category" name="category" required>
 <option value="" disabled <?php if ($cat === "") echo "selected"; ?> hidden>Select</option>
 <?php foreach ($categories as $c): ?>
 <option value="<?php echo htmlspecialchars($c); ?>" <?php if ($cat === $c) echo "selected"; ?>><?php echo htmlspecialchars($c); ?></option>
 <?php endforeach; ?>
 </select>
 <span class="error" id="categoryError"></span>
 </div>

 <div class="form-group">
 <label for="venue">Venue</label>
 <select id="venue" name="venue" required>
 <option value="" disabled <?php if ($ven === "") echo "selected"; ?> hidden>Select</option>
 <?php foreach ($venues as $v): ?>
 <option value="<?php echo htmlspecialchars($v); ?>" <?php if ($ven === $v) echo "selected"; ?>><?php echo htmlspecialchars($v); ?></option>
 <?php endforeach; ?>
 </select>
 <span class="error" id="venueError"></span>
 </div>

 <div class="form-group">
 <label for="eventDate">Event Date</label>
 <input type="date" id="eventDate" name="event_date"
 value="<?php echo htmlspecialchars($edit["event_date"] ?? ""); ?>">
 <span class="error" id="eventDateError"></span>
 </div>

 <div class="form-group">
 <label for="seatType">Seat Type</label>
 <select id="seatType" name="seat_type" required>
 <option value="" disabled <?php if ($seat === "") echo "selected"; ?> hidden>Select</option>
 <?php foreach ($seatTypes as $s): ?>
 <option value="<?php echo htmlspecialchars($s); ?>" <?php if ($seat === $s) echo "selected"; ?>><?php echo htmlspecialchars($s); ?></option>
 <?php endforeach; ?>
 </select>
 <span class="error" id="seatTypeError"></span>
 </div>

 <div class="form-group">
 <label for="price">Ticket Price (Tk)</label>
 <input type="text" id="price" name="price" placeholder="e.g. 500"
 value="<?php echo htmlspecialchars($edit["price"] ?? ""); ?>">
 <span class="error" id="priceError"></span>
 </div>

 <div class="form-group">
 <label for="seats">Total Seats</label>
 <input type="text" id="seats" name="total_seats" placeholder="1 to 1000"
 value="<?php echo htmlspecialchars($edit["total_seats"] ?? ""); ?>">
 <span class="error" id="seatsError"></span>
 </div>

 <button type="submit"><?php echo $edit ? "Update Event" : "Create Event"; ?></button>
 <?php if ($edit): ?>
 <p class="links"><a href="create_event.php">Cancel</a></p>
 <?php endif; ?>
 </form>
 </div>
 </div>

 </div>
 <script src="../js/organizer.js"></script>
</body>
</html>
