<?php
session_start();
require_once "../model/eventModel.php";

// Only a logged-in Organizer can open this page
if (($_SESSION["role"] ?? "") !== "Organizer") {
 header("Location: login.php");
 exit();
}
$organizer_id = (int)$_SESSION["user_id"];
$events = getEventsByOrganizer($organizer_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>My Events | EventHub</title>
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
 <h1>My Events</h1>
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
 <th>Title</th><th>Category</th><th>Venue</th><th>Date</th>
 <th>Seat Type</th><th>Price</th><th>Seats</th><th>Status</th><th>Action</th>
 </tr>
 <?php foreach ($events as $e): ?>
 <tr>
 <td><?php echo htmlspecialchars($e["title"]); ?></td>
 <td><?php echo htmlspecialchars($e["category"]); ?></td>
 <td><?php echo htmlspecialchars($e["venue"]); ?></td>
 <td><?php echo htmlspecialchars($e["event_date"]); ?></td>
 <td><?php echo htmlspecialchars($e["seat_type"]); ?></td>
 <td>Tk <?php echo number_format($e["price"], 2); ?></td>
 <td><?php echo (int)$e["total_seats"]; ?></td>
 <td class="status-<?php echo strtolower(htmlspecialchars($e["status"])); ?>"><?php echo htmlspecialchars($e["status"]); ?></td>
 <td>
 <a class="edit-link" href="create_event.php?edit=<?php echo (int)$e["id"]; ?>">Edit</a>
 <form action="../controller/organizerController.php" method="POST" style="display:inline;"
 onsubmit="return confirm('Delete this event?');">
 <input type="hidden" name="action" value="delete">
 <input type="hidden" name="id" value="<?php echo (int)$e["id"]; ?>">
 <button type="submit" class="delete-btn">Delete</button>
 </form>
 </td>
 </tr>
 <?php endforeach; ?>
 </table>
 </div>

 </div>
</body>
</html>
