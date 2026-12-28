<?php
require_once "db.php";

// REGISTER: insert a new user (password is saved as a hash)
function registerUser($user)
{
 $conn = connectDB();
 $hash = password_hash($user["password"], PASSWORD_DEFAULT);
 $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, mobile, password, role) VALUES (?, ?, ?, ?, ?)");
 mysqli_stmt_bind_param($stmt, "sssss", $user["name"], $user["email"], $user["mobile"], $hash, $user["role"]);
 $ok = mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $ok; // true or false
}

// Is this email already in the database? (true/false)
function emailExists($email)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
 mysqli_stmt_bind_param($stmt, "s", $email);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $row = mysqli_fetch_assoc($result);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $row ? true : false;
}

// LOGIN: find the user by email and check the password. Returns the user row or false
function checkLogin($email, $password)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
 mysqli_stmt_bind_param($stmt, "s", $email);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $row = mysqli_fetch_assoc($result);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 if ($row && password_verify($password, $row["password"])) {
 return $row;
 }
 return false;
}

// RESET PASSWORD: save a new password for this email
function updatePassword($email, $newPassword)
{
 $conn = connectDB();
 $hash = password_hash($newPassword, PASSWORD_DEFAULT);
 $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = ?");
 mysqli_stmt_bind_param($stmt, "ss", $hash, $email);
 $ok = mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $ok;
}

// PROFILE (view): get one user by id
function getUserById($id)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
 mysqli_stmt_bind_param($stmt, "i", $id);
 mysqli_stmt_execute($stmt);
 $result = mysqli_stmt_get_result($stmt);
 $user = mysqli_fetch_assoc($result); // null if not found
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $user;
}

// PROFILE (edit): update name, mobile, bio and picture. The id is the LAST value
function updateProfile($user)
{
 $conn = connectDB();
 $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, mobile = ?, bio = ?, picture = ? WHERE id = ?");
 mysqli_stmt_bind_param($stmt, "ssssi", $user["name"], $user["mobile"], $user["bio"], $user["picture"], $user["id"]);
 $ok = mysqli_stmt_execute($stmt);
 mysqli_stmt_close($stmt);
 mysqli_close($conn);
 return $ok;
}
?>
