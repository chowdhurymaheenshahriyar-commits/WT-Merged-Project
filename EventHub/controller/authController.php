<?php
session_start();
require_once "../model/userModel.php";

// Password rules (used by register and reset). Returns an error message or ""
function checkPassword($pw, $confirm)
{
 if ($pw === "") {
 return "Password is required.";
 } elseif (strlen($pw) < 8) {
 return "Password must be at least 8 characters.";
 } elseif (!preg_match("/[A-Z]/", $pw)) {
 return "Password needs at least one uppercase letter.";
 } elseif (!preg_match("/[a-z]/", $pw)) {
 return "Password needs at least one lowercase letter.";
 } elseif (!preg_match("/[0-9]/", $pw)) {
 return "Password needs at least one digit.";
 } elseif (!preg_match("/[^A-Za-z0-9]/", $pw)) {
 return "Password needs at least one special character.";
 } elseif ($pw !== $confirm) {
 return "Passwords do not match.";
 }
 return "";
}

// ---------- Logout ----------
if (($_GET["action"] ?? "") === "logout") {
 $_SESSION = [];
 session_destroy();
 header("Location: ../view/login.php");
 exit();
}

$redirect = "../view/login.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $action = $_POST["action"] ?? "";

 // ---------- REGISTER ----------
 if ($action === "register") {
 $redirect = "../view/register.php";
 $user = [
 "name" => trim($_POST["name"] ?? ""),
 "email" => trim($_POST["email"] ?? ""),
 "mobile" => trim($_POST["mobile"] ?? ""),
 "password" => $_POST["password"] ?? "",
 "role" => trim($_POST["role"] ?? "")
 ];
 $confirm = $_POST["confirm"] ?? "";
 $errors = [];

 if ($user["name"] === "") {
 $errors[] = "Name is required.";
 } elseif (!preg_match("/^[a-zA-Z ]+$/", $user["name"])) {
 $errors[] = "Name can contain only letters and spaces.";
 } elseif (strlen($user["name"]) < 3) {
 $errors[] = "Name must be at least 3 characters.";
 }
 if ($user["email"] === "") {
 $errors[] = "Email is required.";
 } elseif (!filter_var($user["email"], FILTER_VALIDATE_EMAIL)) {
 $errors[] = "Email format is not valid.";
 }
 if (!preg_match("/^01[3-9][0-9]{8}$/", $user["mobile"])) {
 $errors[] = "Mobile must be 11 digits starting with 013 to 019.";
 }
 $pwError = checkPassword($user["password"], $confirm);
 if ($pwError !== "") {
 $errors[] = $pwError;
 }
 if (!in_array($user["role"], ["Attendee", "Organizer"])) {
 $errors[] = "Please select Attendee or Organizer.";
 }
 if (!isset($_POST["terms"])) {
 $errors[] = "You must accept the terms.";
 }

 if (!empty($errors)) {
 $_SESSION["errors"] = $errors;
 } elseif (emailExists($user["email"])) {
 $_SESSION["errors"] = ["This email is already registered."];
 } elseif (registerUser($user)) {
 $_SESSION["success"] = "Account created successfully! Please login.";
 $redirect = "../view/login.php";
 } else {
 $_SESSION["errors"] = ["Could not create the account. Please try again."];
 }
 }

 // ---------- LOGIN ----------
 elseif ($action === "login") {
 $email = trim($_POST["email"] ?? "");
 $password = $_POST["password"] ?? "";
 $role = trim($_POST["role"] ?? "");
 $errors = [];

 // Where each role goes after login (change these after the team merges the project)
 $dashboards = [
 "Admin" => "../view/index.php",
 "Organizer" => "../view/organizer_dashboard.php",
 "Attendee" => "../view/attendee_dashboard.php",
 ];

 if ($email === "") {
 $errors[] = "Email is required.";
 } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 $errors[] = "Email format is not valid.";
 }
 if ($password === "") {
 $errors[] = "Password is required.";
 } elseif (strlen($password) < 8) {
 $errors[] = "Password must be at least 8 characters.";
 }
 if (!in_array($role, ["Admin", "Organizer", "Attendee"])) {
 $errors[] = "Please select a role.";
 }

 if (empty($errors)) {
 $user = checkLogin($email, $password);
 if (!$user) {
 $errors[] = "Wrong email or password.";
 } elseif (strtolower($user["status"]) === "blocked") {
 $errors[] = "Your account is blocked. Please contact the admin.";
 } elseif ($user["role"] !== $role) {
 $errors[] = "This account is not registered as " . $role . ".";
 } else {
 $_SESSION["user_id"] = $user["id"]; // session
 $_SESSION["user_name"] = $user["name"];
 $_SESSION["role"] = $user["role"];
 setcookie("last_email", $email, time() + (7 * 24 * 60 * 60), "/"); // cookie
 $redirect = $dashboards[$role];
 }
 }
 if (!empty($errors)) {
 $_SESSION["errors"] = $errors;
 }
 }

 // ---------- FORGOT PASSWORD ----------
 elseif ($action === "forgot") {
 $redirect = "../view/forgot_password.php";
 $email = trim($_POST["email"] ?? "");

 if ($email === "") {
 $_SESSION["errors"] = ["Email is required."];
 } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 $_SESSION["errors"] = ["Email format is not valid."];
 } elseif (!emailExists($email)) {
 $_SESSION["errors"] = ["No account found with this email."];
 } else {
 $_SESSION["reset_email"] = $email; // remember who is resetting
 $_SESSION["success"] = "Email verified. Enter your new password.";
 $redirect = "../view/reset_password.php";
 }
 }

 // ---------- RESET PASSWORD ----------
 elseif ($action === "reset") {
 $redirect = "../view/reset_password.php";
 $password = $_POST["password"] ?? "";
 $confirm = $_POST["confirm"] ?? "";

 if (!isset($_SESSION["reset_email"])) {
 $_SESSION["errors"] = ["Please enter your email first."];
 $redirect = "../view/forgot_password.php";
 } else {
 $pwError = checkPassword($password, $confirm);
 if ($pwError !== "") {
 $_SESSION["errors"] = [$pwError];
 } elseif (updatePassword($_SESSION["reset_email"], $password)) {
 unset($_SESSION["reset_email"]);
 $_SESSION["success"] = "Password reset successful. You can now login.";
 $redirect = "../view/login.php";
 } else {
 $_SESSION["errors"] = ["Could not reset the password."];
 }
 }
 }
}

header("Location: " . $redirect);
exit();
?>
