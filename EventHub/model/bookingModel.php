<?php
require_once "db.php";

// LISTING: all approved events that have not happened yet
function getOpenEvents()
{
 $conn = connectDB();
 $result = mysqli_query($conn, "SELECT * FROM events WHERE status = 'Approved' AND event_date >= CURDATE() ORDER BY event_date");
 $events = [];
 while ($row = mysqli_fetch_assoc($result)) {
 $events[] = $row;
 }
 mysqli_close($conn);
 return $events;
}

// Categories that are really used by open events (for the category filter)
function getEventCategories()
{
 $conn = connectDB();
 $result = mysqli_query($conn, "SELECT DISTINCT category FROM events WHERE status = 'Approved' AND event_date >= CURDATE() ORDER BY category");
 $names = [];
 while ($row = mysqli_fetch_assoc($result)) {
 $names[] = $row["category"];
 }
 mysqli_close($conn);
 return $names;
}

// DETAILS: one open event (with the organizer's name). Returns null if not found
function getOpenEventById($id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT e.*, COALESCE(u.name, 'Unknown') AS organizer_name FROM events e LEFT JOIN users u ON e.organizer_id = u.id WHERE e.id = ? AND e.status = 'Approved' AND e.event_date >= CURDATE()");
 mysqli_stmt_bind_param($stmt, "i", $id);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $event = mysqli_fetch_assoc($result);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $event;
}

// SEATS: the seat numbers that are already booked for an event
function getBookedSeats($event_id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT bs.seat_label FROM booking_seats bs JOIN bookings b ON bs.booking_id = b.id WHERE bs.event_id = ?");
 mysqli_stmt_bind_param($stmt, "i", $event_id);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $seats = [];
 while ($row = mysqli_fetch_assoc($result)) {
 $seats[] = $row["seat_label"];
 }
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $seats;
}

// BOOK: save the booking, its seats and its payment. Returns the booking id or false
function createBooking($b)
{
 $conn = connectDB();
 try {
 $count = count($b["seats"]);
 $today = date("Y-m-d");

 // 1. the booking
 $stmt = mysqli_prepare($conn, "INSERT INTO bookings (event_id, user_id, seats, amount, booking_date) VALUES (?, ?, ?, ?, ?)");
 mysqli_stmt_bind_param($stmt, "iiids", $b["event_id"], $b["user_id"], $count, $b["amount"], $today);
 mysqli_stmt_execute($stmt);
 $booking_id = mysqli_insert_id($conn);
 mysqli_stmt_close($stmt);

 // 2. one row for each seat (fails if someone else booked the seat a moment ago)
 $stmt = mysqli_prepare($conn, "INSERT INTO booking_seats (booking_id, event_id, seat_label) VALUES (?, ?, ?)");
 foreach ($b["seats"] as $seat) {
 mysqli_stmt_bind_param($stmt, "iis", $booking_id, $b["event_id"], $seat);
 mysqli_stmt_execute($stmt);
 }
 mysqli_stmt_close($stmt);

 // 3. the payment
 $stmt = mysqli_prepare($conn, "INSERT INTO payments (booking_id, method, account_last4, amount, paid_date) VALUES (?, ?, ?, ?, ?)");
 mysqli_stmt_bind_param($stmt, "issds", $booking_id, $b["method"], $b["account_last4"], $b["amount"], $today);
 mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);

 mysqli_close($conn);
 return $booking_id;
 } catch (mysqli_sql_exception $e) {
 // something failed: undo everything that was saved
 if (isset($booking_id)) {
 $id = (int)$booking_id;
 mysqli_query($conn, "DELETE FROM booking_seats WHERE booking_id = $id");
 mysqli_query($conn, "DELETE FROM payments WHERE booking_id = $id");
 mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");
 }
 mysqli_close($conn);
 return false;
 }
}

// MY BOOKINGS: all bookings of one attendee
function getMyBookings($user_id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT b.id, e.title, e.venue, e.event_date, b.seats, b.amount, b.booking_date, COALESCE(GROUP_CONCAT(bs.seat_label ORDER BY CAST(bs.seat_label AS UNSIGNED) SEPARATOR ', '), '-') AS seat_list, COALESCE(p.method, '-') AS method FROM bookings b JOIN events e ON b.event_id = e.id LEFT JOIN booking_seats bs ON bs.booking_id = b.id LEFT JOIN payments p ON p.booking_id = b.id WHERE b.user_id = ? GROUP BY b.id, e.title, e.venue, e.event_date, b.seats, b.amount, b.booking_date, p.method ORDER BY b.id DESC");
 mysqli_stmt_bind_param($stmt, "i", $user_id);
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

// DASHBOARD: the 4 numbers on the attendee dashboard
function getAttendeeStats($user_id)
{
 $conn = connectDB();
 $id = (int)$user_id;
 $stats = [];

 $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events WHERE status = 'Approved' AND event_date >= CURDATE()");
 $row = mysqli_fetch_assoc($result);
 $stats["available"] = $row["total"];

 $result = mysqli_query($conn, "SELECT COUNT(*) AS total, COALESCE(SUM(amount), 0) AS spent FROM bookings WHERE user_id = $id");
 $row = mysqli_fetch_assoc($result);
 $stats["bookings"] = $row["total"];
 $stats["spent"] = $row["spent"];

 $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings b JOIN events e ON b.event_id = e.id WHERE b.user_id = $id AND e.event_date >= CURDATE()");
 $row = mysqli_fetch_assoc($result);
 $stats["upcoming"] = $row["total"];

 mysqli_close($conn);
 return $stats;
}
?>
