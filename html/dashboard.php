<?php
session_start();
$conn = new mysqli("localhost","root","","naerls_union");
if($conn->connect_error) die("Database error");

if(!isset($_SESSION['id'])){
    header("Location: ../html/login.html");
    exit;
}

$id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM members WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("No registration record found.");
}

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard - NAERLS Union</title>
<link rel="stylesheet" href="../style.css">
<link rel="icon" type="image/x-icon" href="../abu.ico">
</head>
<body>

<div class="container">
    <h1>User Registration Dashboard</h1>
    <p class="subtitle">NAERLS Adopted Village Cooperatives Union</p>

    <!-- PERSONAL INFO -->
    <div class="card">
        <h2>Personal Information</h2>
        <div class="info-grid">
            <div><span>Registration No</span><strong><?= $data['reg_number'] ?></strong></div>
            <div><span>Full Name</span><strong><?= $data['first_name'] ?> <?= $data['middle_name'] ?> <?= $data['surname'] ?></strong></div>
            <div><span>Gender</span><strong><?= $data['gender'] ?></strong></div>
            <div><span>Date of Birth</span><strong><?= $data['dob'] ?></strong></div>
            <div><span>Phone</span><strong><?= $data['phone'] ?></strong></div>
            <div><span>Email</span><strong><?= $data['email'] ?></strong></div>
            <div><span>NIN</span><strong><?= $data['nin'] ?></strong></div>
            <div><span>Disability</span><strong><?= $data['disability'] ?></strong></div>
            <div class="full"><span>Address</span><strong><?= $data['address'] ?></strong></div>
        </div>
    </div>

    <!-- LOCATION -->
    <div class="card">
        <h2>Location Details</h2>
        <div class="info-grid">
            <div><span>State</span><strong><?= $data['state_origin'] ?></strong></div>
            <div><span>LGA</span><strong><?= $data['lga'] ?></strong></div>
            <div><span>Ward</span><strong><?= $data['ward'] ?></strong></div>
            <div><span>Longitude</span><strong><?= $data['longitude'] ?></strong></div>
            <div><span>Latitude</span><strong><?= $data['latitude'] ?></strong></div>
        </div>
    </div>

    <!-- FARM INFO -->
    <div class="card">
        <h2>Farm Details</h2>
        <div class="info-grid">
            <div><span>Farm Location</span><strong><?= $data['farm_location'] ?></strong></div>
            <div><span>Farm Size</span><strong><?= $data['farm_size'] ?></strong></div>
            <div><span>Crops</span><strong><?= $data['crops'] ?></strong></div>
            <div><span>Cluster Leader</span><strong><?= $data['cluster_leader'] ?></strong></div>
        </div>
    </div>

    <!-- NEXT OF KIN -->
    <div class="card">
        <h2>Next of Kin</h2>
        <div class="info-grid">
            <div><span>Name</span><strong><?= $data['nok_first_name'] ?> <?= $data['nok_middle_name'] ?> <?= $data['nok_surname'] ?></strong></div>
            <div><span>Relationship</span><strong><?= $data['nok_relationship'] ?></strong></div>
            <div><span>Phone</span><strong><?= $data['nok_phone'] ?></strong></div>
            <div class="full"><span>Address</span><strong><?= $data['nok_address'] ?></strong></div>
        </div>
    </div>

    <!-- DOCUMENTS -->
    <div class="card">
        <h2>Uploaded ID Card image</h2>
        <div class="center">
            <?php if(!empty($data['id_card_photo'])): ?>
                <img src="../uploads/<?= $data['id_card_photo'] ?>" class="id-photo">
            <?php else: ?>
                <p>No ID card image uploaded</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- PAYMENT -->
    <div class="card">
        <h2>Payment Information</h2>
        <div class="info-grid">
            <div><span>Status</span><strong class="paid"><?= $data['payment_status'] ?></strong></div>
            <div><span>Registration Date</span><strong><?= $data['created_at'] ?></strong></div>
        </div>
    </div>

    <!-- <div class="card center">
        <a href="../php/logout.php" class="logout-btn">Logout</a>
    </div> -->

    <div class="card center">
        <a href="../php/download_details.php" class="btn download-btn">Download My Details</a>
        <a href="../php/logout.php" class="logout-btn">Logout</a>
    </div>

</div>

</body>
</html>


