<?php
session_start();
$conn = new mysqli("localhost","root","","naerls_union");
if($conn->connect_error) die("DB error");

// Only admin
if(!isset($_SESSION['admin_id'])){
    header("Location: ../login.html");
    exit;
}

if(!isset($_GET['id'])){
    die("User ID missing");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM members WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows==0) die("User not found");

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Details - Admin</title>
<link rel="stylesheet" href="../style.css">
<link rel="icon" type="image/x-icon" href="../abu.ico">

</head>
<body>
<div class="container">
    <h1>User Details - <?php echo $data['first_name']." ".$data['surname']; ?></h1>

    <div class="card">
        <h2>Personal Info</h2>
        <p><strong>Registration No:</strong> <?php echo $data['reg_number']; ?></p>
        <p><strong>Name:</strong> <?php echo $data['first_name']." ".$data['middle_name']." ".$data['surname']; ?></p>
        <p><strong>Email:</strong> <?php echo $data['email']; ?></p>
        <p><strong>Phone:</strong> <?php echo $data['phone']; ?></p>
        <p><strong>Gender:</strong> <?php echo $data['gender']; ?></p>
        <p><strong>DOB:</strong> <?php echo $data['dob']; ?></p>
        <p><strong>NIN:</strong> <?php echo $data['nin']; ?></p>
        <p><strong>Disability:</strong> <?php echo $data['disability']; ?></p>
        <p><strong>Address:</strong> <?php echo $data['address']; ?></p>
    </div>

    <div class="card">
        <h2>Farm Details</h2>
        <p><strong>Farm Location:</strong> <?php echo $data['farm_location']; ?></p>
        <p><strong>Farm Size:</strong> <?php echo $data['farm_size']; ?></p>
        <p><strong>Crops:</strong> <?php echo $data['crops']; ?></p>
        <p><strong>Cluster Leader:</strong> <?php echo $data['cluster_leader']; ?></p>
    </div>

    <div class="card">
        <h2>Next of Kin</h2>
        <p><strong>Name:</strong> <?php echo $data['nok_first_name']." ".$data['nok_middle_name']." ".$data['nok_surname']; ?></p>
        <p><strong>Relationship:</strong> <?php echo $data['nok_relationship']; ?></p>
        <p><strong>Phone:</strong> <?php echo $data['nok_phone']; ?></p>
        <p><strong>Address:</strong> <?php echo $data['nok_address']; ?></p>
    </div>

    <div class="card">
        <h2>Documents</h2>
        <!-- <p><strong>Passport Photo:</strong></p>
        <img src="../uploads/<?php echo $data['photo']; ?>" width="150"><br>
        <a href="../uploads/<?php echo $data['photo']; ?>" download>Download</a> -->

        <p><strong>ID Card Photo:</strong></p>
        <img src="../uploads/<?php echo $data['id_card_photo']; ?>" width="150"><br>
        <a href="../uploads/<?php echo $data['id_card_photo']; ?>" download>Download</a>
    </div>

    <div class="card">
        <h2>Payment & Registration</h2>
        <p><strong>Service:</strong> <?php echo ($data['service_type']=='id_only') ? 'ID Only' : 'ID + Loan'; ?></p>
        <p><strong>Status:</strong> <?php echo $data['payment_status']; ?></p>
        <p><strong>Registered At:</strong> <?php echo $data['created_at']; ?></p>
    </div>

    <div style="margin-top:20px;">
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </div>

    
</div>
</body>
</html>
