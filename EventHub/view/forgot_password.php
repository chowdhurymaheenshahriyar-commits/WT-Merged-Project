<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>Forgot Password | EventHub</title>
 <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth">
 <div class="brand">EventHub</div>
 <div class="container">
 <h2>Forgot Password</h2>
 <p>Enter your registered email to reset your password.</p>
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
 <form id="forgotForm" action="../controller/authController.php" method="POST" novalidate>
 <input type="hidden" name="action" value="forgot">
 <div class="form-group">
 <label for="email">Email</label>
 <input type="text" id="email" name="email" placeholder="Enter your email">
 <span class="error" id="emailError"></span>
 </div>
 <button type="submit">Continue</button>
 </form>
 <div class="links">
 <a href="login.php">Back to Login</a>
 </div>
 </div>
 <script src="../js/forgot.js"></script>
</body>
</html>
