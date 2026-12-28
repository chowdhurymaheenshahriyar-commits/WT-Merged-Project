<?php
session_start();
$last_email = $_COOKIE["last_email"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Login | EventHub</title>
 <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth">
 <div class="brand">EventHub</div>
 <div class="container">
 <h2>Login</h2>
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
 <form id="loginForm" action="../controller/authController.php" method="POST" novalidate>
 <input type="hidden" name="action" value="login">
 <div class="form-group">
 <label for="email">Email</label>
 <input type="text" id="email" name="email" placeholder="Enter your email">
 <span class="error" id="emailError"></span>
 </div>
 <div class="form-group">
 <label for="password">Password</label>
 <input type="password" id="password" name="password" placeholder="Enter your password">
 <span class="error" id="passwordError"></span>
 </div>
 <div class="form-group">
 <label for="role">Login As</label>
 <select id="role" name="role" required>
 <option value="" disabled selected hidden>Select</option>
 <option value="Admin">Admin</option>
 <option value="Organizer">Organizer</option>
 <option value="Attendee">Attendee</option>
 </select>
 <span class="error" id="roleError"></span>
 </div>
 <button type="submit">Login</button>
 </form>
 <div class="links">
 <a href="forgot_password.php">Forgot password?</a><br><br>
 New to EventHub? <a href="register.php">Create an account</a>
 </div>
 </div>
 <script src="../js/login.js"></script>
</body>
</html>
