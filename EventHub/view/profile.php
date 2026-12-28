<?php
session_start();
require_once "../model/userModel.php";

// Only a logged-in user can see this page
if (!isset($_SESSION["user_id"])) {
 header("Location: login.php");
 exit();
}
$user = getUserById((int)$_SESSION["user_id"]);
$dash = "#";
if ($_SESSION["role"] === "Admin") {
    $dash = "index.php";
} elseif ($_SESSION["role"] === "Organizer") {
    $dash = "organizer_dashboard.php";
} elseif ($_SESSION["role"] === "Attendee") {
    $dash = "attendee_dashboard.php";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <title>My Profile | EventHub</title>
 <link rel="stylesheet" href="../css/style.css">
</head>
<body>
 <div class="layout">

 <div class="sidebar">
 <h2>EventHub</h2>
 <a href="<?php echo $dash; ?>">Dashboard</a>
 <a href="profile.php">My Profile</a>
 <a href="../controller/authController.php?action=logout">Logout</a>
 </div>

 <div class="main">
 <h1>My Profile</h1>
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

 <div class="cards">

 <!-- View profile -->
 <div class="container">
 <?php if (!empty($user["picture"])): ?>
 <div class="avatar" style="background-image: url('../uploads/<?php echo htmlspecialchars($user["picture"]); ?>');"></div>
 <?php else: ?>
 <div class="avatar"><?php echo htmlspecialchars(strtoupper(substr($user["name"], 0, 1))); ?></div>
 <?php endif; ?>
 <div class="info">
 <p><b>Name:</b> <?php echo htmlspecialchars($user["name"]); ?></p>
 <p><b>Email:</b> <?php echo htmlspecialchars($user["email"]); ?></p>
 <p><b>Mobile:</b> <?php echo htmlspecialchars($user["mobile"]); ?></p>
 <p><b>Role:</b> <?php echo htmlspecialchars($user["role"]); ?></p>
 <p><b>Bio:</b> <?php echo htmlspecialchars($user["bio"] ?? ""); ?></p>
 </div>
 </div>

 <!-- Edit profile -->
 <div class="container">
 <h2>Edit Profile</h2>
 <form id="profileForm" action="../controller/profileController.php" method="POST"
 enctype="multipart/form-data" novalidate>
 <input type="hidden" name="action" value="update">
 <div class="form-group">
 <label for="picture">Profile Picture</label>
 <input type="file" id="picture" name="picture">
 <span class="error" id="pictureError"></span>
 </div>
 <div class="form-group">
 <label for="name">Full Name</label>
 <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>">
 <span class="error" id="nameError"></span>
 </div>
 <div class="form-group">
 <label for="mobile">Mobile Number</label>
 <input type="text" id="mobile" name="mobile" value="<?php echo htmlspecialchars($user["mobile"]); ?>">
 <span class="error" id="mobileError"></span>
 </div>
 <div class="form-group">
 <label for="bio">Bio</label>
 <textarea id="bio" name="bio" rows="3"><?php echo htmlspecialchars($user["bio"] ?? ""); ?></textarea>
 <span class="error" id="bioError"></span>
 </div>
 <button type="submit">Save Changes</button>
 </form>
 </div>

 </div>
 </div>

 </div>
 <script src="../js/profile.js"></script>
</body>
</html>
