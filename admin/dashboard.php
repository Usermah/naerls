<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../html/login.html");
    exit;
}

$conn = new mysqli("localhost","root","","naerls_union");
if($conn->connect_error) die("DB error: ".$conn->connect_error);

$totalMembers = $conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'];
$idOnly = $conn->query("SELECT COUNT(*) as total FROM members WHERE service_type='id_only'")->fetch_assoc()['total'];
$idPlusLoan = $conn->query("SELECT COUNT(*) as total FROM members WHERE service_type='id_plus_loan'")->fetch_assoc()['total'];

$members = $conn->query("SELECT * FROM members ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - NAERLS</title>
<link rel="stylesheet" href="../style.css">
<link rel="icon" type="image/x-icon" href="../abu.ico">
</head>
<body>

<div class="container">
    <h1>Admin Dashboard</h1>
    <p><a href="../php/logout.php" class="logout-btn">Logout</a></p>

    <!-- STAT CARDS -->
    <div class="admin-cards">
        <div class="admin-card red">
            <h3>Total Members</h3>
            <p><?= $totalMembers ?></p>
        </div>

        <div class="admin-card yellow">
            <h3>ID Card Only</h3>
            <p><?= $idOnly ?></p>
        </div>

        <div class="admin-card red">
            <h3>ID Card + Loan</h3>
            <p><?= $idPlusLoan ?></p>
        </div>
    </div>

    <h2>Registered Members</h2>

    <div class="table-wrapper">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Reg Number</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Service Type</th>
                    <th>Payment</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $members->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['reg_number'] ?></td>
                    <td><?= $row['first_name'].' '.$row['surname'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['service_type'] ?></td>
                    <td>
                        <span class="<?= $row['payment_status']=='Paid' ? 'paid-badge' : 'pending-badge' ?>">
                            <?= $row['payment_status'] ?>
                        </span>
                    </td>
                    <td><a class="view-btn" href="view_user.php?id=<?= $row['id'] ?>">View</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
