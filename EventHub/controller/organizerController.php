<?php
session_start();
require_once "../model/eventModel.php";

// Only a logged-in Organizer can use this controller
if (($_SESSION["role"] ?? "") !== "Organizer") {
 header("Location: ../view/login.php");
 exit();
}

$organizer_id = (int)$_SESSION["user_id"]; // the id comes from the session, not from the form
$redirect = "../view/my_events.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $action = $_POST["action"] ?? "";

 // ---------- DELETE ----------
 if ($action === "delete") {
 $id = (int)($_POST["id"] ?? 0);
 if ($id > 0 && getEventById($id, $organizer_id) && deleteEvent($id, $organizer_id)) {
 $_SESSION["success"] = "Event deleted successfully!";
 } else {
 $_SESSION["errors"] = ["Could not delete the event."];
 }
 }

 // ---------- CREATE or UPDATE ----------
 elseif ($action === "create" || $action === "update") {
 $event = [
 "id" => (int)($_POST["id"] ?? 0),
 "organizer_id" => $organizer_id,
 "title" => trim($_POST["title"] ?? ""),
 "category" => trim($_POST["category"] ?? ""),
 "venue" => trim($_POST["venue"] ?? ""),
 "event_date" => trim($_POST["event_date"] ?? ""),
 "seat_type" => trim($_POST["seat_type"] ?? ""),
 "price" => trim($_POST["price"] ?? ""),
 "total_seats" => trim($_POST["total_seats"] ?? "")
 ];
 $errors = [];

 if ($event["title"] === "") {
 $errors[] = "Event title is required.";
 } elseif (strlen($event["title"]) < 3 || strlen($event["title"]) > 100) {
 $errors[] = "Event title must be 3 to 100 characters.";
 }
 if (!in_array($event["category"], getCategoryNames())) {
 $errors[] = "Please select a valid category.";
 }
 if (!in_array($event["venue"], getVenues())) {
 $errors[] = "Please select a valid venue.";
 }
 if ($event["event_date"] === "") {
 $errors[] = "Event date is required.";
 } elseif (strtotime($event["event_date"]) === false) {
 $errors[] = "Event date is not valid.";
 } elseif ($event["event_date"] < date("Y-m-d")) {
 $errors[] = "Event date cannot be in the past.";
 }
 if (!in_array($event["seat_type"], getSeatTypes())) {
 $errors[] = "Please select a valid seat type.";
 }
 if (!is_numeric($event["price"]) || $event["price"] <= 0) {
 $errors[] = "Price must be greater than 0.";
 }
 if (filter_var($event["total_seats"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 1000]]) === false) {
 $errors[] = "Total seats must be a whole number from 1 to 1000.";
 }
 if ($action === "update" && !getEventById($event["id"], $organizer_id)) {
 $errors[] = "Event not found.";
 }

 if (!empty($errors)) {
 $_SESSION["errors"] = $errors;
 $redirect = "../view/create_event.php";
 if ($action === "update") {
 $redirect = "../view/create_event.php?edit=" . $event["id"]; // stay in edit mode
 }
 } elseif ($action === "create") {
 if (addEvent($event)) {
 $_SESSION["success"] = "Event created successfully! It is waiting for admin approval.";
 } else {
 $_SESSION["errors"] = ["Could not save the event."];
 }
 } else {
 if (updateEvent($event)) {
 $_SESSION["success"] = "Event updated successfully!";
 } else {
 $_SESSION["errors"] = ["Could not update the event."];
 }
 }
 }
}

header("Location: " . $redirect);
exit();
?>
