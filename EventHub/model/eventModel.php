<?php
require_once "db.php";

// Fixed lists used by the form and by the controller
function getVenues()
{
 return ["Dhaka Convention Hall", "Chattogram Club Arena", "Sylhet Open Stadium", "Khulna Art Center"];
}

function getSeatTypes()
{
 return ["Regular", "VIP", "Premium"];
}

// Category names come from the categories table (Member 2 manages it)
function getCategoryNames()
{
 $conn = connectDB();
 $result = mysqli_query($conn, "SELECT category_name FROM categories ORDER BY category_name");
 $names = [];
 while ($row = mysqli_fetch_assoc($result)) {
 $names[] = $row["category_name"];
 }
 mysqli_close($conn);
 return $names;
}

// CREATE: add a new event (it starts as Pending, so the Admin can approve it)
function addEvent($event)
{
 $conn = connectDB();
 $price = (float)$event["price"];
 $seats = (int)$event["total_seats"];
 $stmt = mysqli_prepare($conn, "INSERT INTO events (organizer_id, title, category, venue, event_date, seat_type, price, total_seats) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
 mysqli_stmt_bind_param($stmt, "isssssdi", $event["organizer_id"], $event["title"], $event["category"], $event["venue"], $event["event_date"], $event["seat_type"], $price, $seats);
 $ok = mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $ok; // true or false
}

// VIEW ALL: all events of one organizer
function getEventsByOrganizer($organizer_id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE organizer_id = ? ORDER BY id DESC");
 mysqli_stmt_bind_param($stmt, "i", $organizer_id);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $events = [];
 while ($row = mysqli_fetch_assoc($result)) {
 $events[] = $row;
 }
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $events;
}

// VIEW ONE: used to fill the edit form (only if the event belongs to this organizer)
function getEventById($id, $organizer_id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT * FROM events WHERE id = ? AND organizer_id = ?");
 mysqli_stmt_bind_param($stmt, "ii", $id, $organizer_id);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $event = mysqli_fetch_assoc($result); // null if not found
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $event;
}

// UPDATE: the id and organizer_id are the LAST two values
function updateEvent($event)
{
 $conn = connectDB();
 $price = (float)$event["price"];
 $seats = (int)$event["total_seats"];
 $stmt = mysqli_prepare($conn, "UPDATE events SET title = ?, category = ?, venue = ?, event_date = ?, seat_type = ?, price = ?, total_seats = ? WHERE id = ? AND organizer_id = ?");
 mysqli_stmt_bind_param($stmt, "sssssdiii", $event["title"], $event["category"], $event["venue"], $event["event_date"], $event["seat_type"], $price, $seats, $event["id"], $event["organizer_id"]);
 $ok = mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $ok;
}

// DELETE: remove the event and its bookings
function deleteEvent($id, $organizer_id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "DELETE FROM bookings WHERE event_id = ?");
 mysqli_stmt_bind_param($stmt, "i", $id);
 mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);

 $stmt = mysqli_prepare($conn, "DELETE FROM events WHERE id = ? AND organizer_id = ?");
 mysqli_stmt_bind_param($stmt, "ii", $id, $organizer_id);
 $ok = mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $ok;
}

// DASHBOARD: the 4 numbers on the organizer dashboard
function getOrganizerStats($organizer_id)
{
 $conn = connectDB();
 $id = (int)$organizer_id;
 $stats = [];

 $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events WHERE organizer_id = $id");
 $row = mysqli_fetch_assoc($result);
 $stats["events"] = $row["total"];

 $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events WHERE organizer_id = $id AND status = 'Pending'");
 $row = mysqli_fetch_assoc($result);
 $stats["pending"] = $row["total"];

 $result = mysqli_query($conn, "SELECT COUNT(b.id) AS total, COALESCE(SUM(b.amount), 0) AS sales FROM bookings b JOIN events e ON b.event_id = e.id WHERE e.organizer_id = $id");
 $row = mysqli_fetch_assoc($result);
 $stats["bookings"] = $row["total"];
 $stats["sales"] = $row["sales"];

 mysqli_close($conn);
 return $stats;
}

// BOOKINGS: every booking made for this organizer's events
function getOrganizerBookings($organizer_id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT b.id, e.title, u.name AS attendee, b.seats, b.amount, b.booking_date FROM bookings b JOIN events e ON b.event_id = e.id JOIN users u ON b.user_id = u.id WHERE e.organizer_id = ? ORDER BY b.id DESC");
 mysqli_stmt_bind_param($stmt, "i", $organizer_id);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $bookings = [];
 while ($row = mysqli_fetch_assoc($result)) {
 $bookings[] = $row;
 }
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $bookings;
}

// SALES SUMMARY: tickets sold and money earned for each event
function getSalesSummary($organizer_id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT e.title, COALESCE(SUM(b.seats), 0) AS tickets, COALESCE(SUM(b.amount), 0) AS sales FROM events e LEFT JOIN bookings b ON b.event_id = e.id WHERE e.organizer_id = ? GROUP BY e.id, e.title ORDER BY e.id DESC");
 mysqli_stmt_bind_param($stmt, "i", $organizer_id);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $summary = [];
 while ($row = mysqli_fetch_assoc($result)) {
 $summary[] = $row;
 }
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $summary;
}
?>
