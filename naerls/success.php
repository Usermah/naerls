<?php
session_start();
if(!isset($_SESSION['reg_number'])){
    header("Location: register.html");
    exit();
}
$reg_number = $_SESSION['reg_number'];
unset($_SESSION['reg_number']);
?>
<!DOCTYPE html>
<html>
<head>
<title>Registration Successful</title>
<link rel="stylesheet" href="style.css">
<link rel="icon" type="image/x-icon" href="abu.ico">

</head>
<body>


<!-- <div class="container">
    <h1>Registration Successful!</h1>
    <p>Your Registration Number: <strong><?php echo htmlspecialchars($reg_number); ?></strong></p>
    <!-- Changed from register.html to dashboard.php -->
    <button onclick="window.location.href='dashboard.php'">Go to Dashboard</button>
</div> -->

<div  class="container success-box">
    <h1>Registration Successful!</h1>
    <p>Your Registration Number: <strong><?php echo htmlspecialchars($reg_number); ?></strong></p>
    <!-- Changed from register.html to dashboard.php -->
    <button onclick="window.location.href='dashboard.php'">View Profile</button>
</div>





</body>
</html>

