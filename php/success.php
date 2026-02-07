<?php
session_start();
if(!isset($_SESSION['reg_number'])){
    header("Location: ../html/register.html");
    exit();
}
$reg_number = $_SESSION['reg_number'];
unset($_SESSION['reg_number']);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="icon" type="image/x-icon" href="../abu.ico">
<title>Registration Successful</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container success-box">
    <h1>Registration Successful!</h1>
    <p>Your Registration Number: <strong><?php echo $reg_number; ?></strong></p>
    <button onclick="window.location.href='../html/dashboard.php'">View Profile</button>
</div>

</body>
</html>

