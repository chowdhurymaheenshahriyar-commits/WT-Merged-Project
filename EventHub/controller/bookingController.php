<?php
session_start();
require_once "../model/bookingModel.php";

// Only a logged-in Attendee can use this controller
if (($_SESSION["role"] ?? "") !== "Attendee") {
 header("Location: ../view/login.php");
 exit();
}

$user_id = (int)$_SESSION["user_id"]; // the id comes from the session, not from the form
$redirect = "../view/attendee_events.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $action = $_POST["action"] ?? "";

 // ---------- RESERVE: the attendee chose seats ----------
 if ($action === "reserve") {
 $event_id = (int)($_POST["event_id"] ?? 0);
 $seatText = trim($_POST["seats"] ?? "");
 $redirect = "../view/select_seats.php?id=" . $event_id;
 $errors = [];
 $seats = [];

 $event = getOpenEventById($event_id);
 if (!$event) {
 $errors[] = "Event not found or no longer available.";
 $redirect = "../view/attendee_events.php";
 } elseif ($seatText === "") {
 $errors[] = "Please select at least 1 seat.";
 } else {
 foreach (explode(",", $seatText) as $s) {
 $s = trim($s);
 if (!ctype_digit($s) || (int)$s < 1 || (int)$s > (int)$event["total_seats"]) {
 $errors[] = "Seat " . $s . " is not valid.";
 } else {
 $seats[] = (string)(int)$s;
 }
 }
 $seats = array_values(array_unique($seats));
 if (count($seats) > 6) {
 $errors[] = "You can book at most 6 seats.";
 }
 $taken = getBookedSeats($event_id);
 foreach ($seats as $s) {
 if (in_array($s, $taken, true)) {
 $errors[] = "Seat " . $s . " is already booked.";
 }
 }
 }

 if (!empty($errors)) {
 $_SESSION["errors"] = $errors;
 } else {
 sort($seats, SORT_NUMERIC);
 $_SESSION["pending"] = ["event_id" => $event_id, "seats" => $seats];
 $redirect = "../view/payment.php";
 }
 }

 // ---------- PAY: the attendee pays and the booking is saved ----------
 elseif ($action === "pay") {
 $redirect = "../view/payment.php";
 $pending = $_SESSION["pending"] ?? null;
 $errors = [];

 if (!$pending) {
 $errors[] = "Please select your seats first.";
 $redirect = "../view/attendee_events.php";
 } else {
 $method = trim($_POST["method"] ?? "");
 $account = preg_replace("/\s+/", "", $_POST["account"] ?? "");

 if (!in_array($method, ["bKash", "Nagad", "Card"])) {
 $errors[] = "Please select a payment method.";
 } elseif ($method === "Card") {
 if (!preg_match("/^[0-9]{16}$/", $account)) {
 $errors[] = "Card number must be 16 digits.";
 }
 } else {
 if (!preg_match("/^01[3-9][0-9]{8}$/", $account)) {
 $errors[] = "Mobile number must be 11 digits starting with 013 to 019.";
 }
 }

 if (empty($errors)) {
 $event = getOpenEventById($pending["event_id"]);
 if (!$event) {
 unset($_SESSION["pending"]);
 $errors[] = "This event is no longer available.";
 $redirect = "../view/attendee_events.php";
 } else {
 $booking = [
 "event_id" => (int)$pending["event_id"],
 "user_id" => $user_id,
 "seats" => $pending["seats"],
 "amount" => (float)$event["price"] * count($pending["seats"]), // the price is read again from the database
 "method" => $method,
 "account_last4" => substr($account, -4)
 ];
 if (createBooking($booking)) {
 unset($_SESSION["pending"]);
 $_SESSION["success"] = "Payment successful! Your booking is confirmed.";
 $redirect = "../view/my_bookings.php";
 } else {
 unset($_SESSION["pending"]);
 $errors[] = "Could not complete the booking. A seat may have just been taken. Please choose again.";
 $redirect = "../view/select_seats.php?id=" . (int)$pending["event_id"];
 }
 }
 }
 }

 if (!empty($errors)) {
 $_SESSION["errors"] = $errors;
 }
 }
}

header("Location: " . $redirect);
exit();
?>
