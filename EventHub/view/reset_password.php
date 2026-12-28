<?php
session_start();
// Nobody can open this page without entering a registered email first
if (!isset($_SESSION["reset_email"])) {
 header("Location: forgot_password.php");
 exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Reset Password | EventHub</title>
 <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth">
 <div class="brand">EventHub</div>
 <div class="container">
 <h2>Reset Password</h2>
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
 <form id="resetForm" action="../controller/authController.php" method="POST" novalidate>
 <input type="hidden" name="action" value="reset">
 <div class="form-group">
 <label for="password">New Password</label>
 <input type="password" id="password" name="password" placeholder="Enter new password">
 <span class="error" id="passwordError"></span>
 </div>
 <div class="form-group">
 <label for="confirm">Confirm New Password</label>
 <input type="password" id="confirm" name="confirm" placeholder="Re-enter new password">
 <span class="error" id="confirmError"></span>
 </div>
 <button type="submit">Reset Password</button>
 </form>
 <div class="links">
 <a href="login.php">Back to Login</a>
 </div>
 </div>
 <script src="../js/reset.js"></script>
</body>
</html>
