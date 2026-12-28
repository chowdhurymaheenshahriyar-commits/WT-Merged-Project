<?php
session_start();
require_once "../model/userModel.php";

// Only a logged-in user can use this controller
if (!isset($_SESSION["user_id"])) {
 header("Location: ../view/login.php");
 exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
 $action = $_POST["action"] ?? "";

 // ---------- UPDATE PROFILE ----------
 if ($action === "update") {
 $id = (int)$_SESSION["user_id"]; // the id comes from the session, not from the form
 $name = trim($_POST["name"] ?? "");
 $mobile = trim($_POST["mobile"] ?? "");
 $bio = trim($_POST["bio"] ?? "");
 $errors = [];

 if ($name === "") {
 $errors[] = "Name is required.";
 } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
 $errors[] = "Name can contain only letters and spaces.";
 } elseif (strlen($name) < 3) {
 $errors[] = "Name must be at least 3 characters.";
 }
 if (!preg_match("/^01[3-9][0-9]{8}$/", $mobile)) {
 $errors[] = "Mobile must be 11 digits starting with 013 to 019.";
 }
 if (strlen($bio) > 100) {
 $errors[] = "Bio can be at most 100 characters.";
 }

 // Picture: optional, but checked if the user chose one
 $file = $_FILES["picture"] ?? null;
 $hasFile = $file && $file["error"] !== UPLOAD_ERR_NO_FILE;
 $ext = "";
 if ($hasFile) {
 $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
 if ($file["error"] !== UPLOAD_ERR_OK) {
 $errors[] = "Picture upload failed. Please try again.";
 } elseif (!in_array($ext, ["jpg", "jpeg", "png"])) {
 $errors[] = "Only JPG and PNG pictures are allowed.";
 } elseif ($file["size"] > 2 * 1024 * 1024) {
 $errors[] = "Picture must be 2 MB or smaller.";
 }
 }

 if (!empty($errors)) {
 $_SESSION["errors"] = $errors;
 } else {
 $old = getUserById($id);
 $picture = $old["picture"]; // keep the old picture unless a new one is chosen
 if ($hasFile) {
 $picture = uniqid("img_") . "." . $ext; // unique file name
 move_uploaded_file($file["tmp_name"], "../uploads/" . $picture);
 }
 $user = [
 "id" => $id,
 "name" => $name,
 "mobile" => $mobile,
 "bio" => $bio,
 "picture" => $picture
 ];
 if (updateProfile($user)) {
 $_SESSION["user_name"] = $name;
 $_SESSION["success"] = "Profile updated successfully!";
 } else {
 $_SESSION["errors"] = ["Could not update the profile."];
 }
 }
 }
}

header("Location: ../view/profile.php");
exit();
?>
