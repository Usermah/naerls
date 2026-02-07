<?php
session_start();

$conn = new mysqli("localhost", "root", "", "naerls_union");
if ($conn->connect_error) {
    die("DB error: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // ================= USER LOGIN =================
    if ($role == 'user') {

        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            $id = $row['id'];
            $hashedPassword = $row['password'];

            if (!empty($hashedPassword) && password_verify($password, $hashedPassword)) {
                $_SESSION['id'] = $id;
                header("Location: ../html/dashboard.php");
                exit;
            }
        }

        die("Invalid username/email or password <a href='../html/login.html'>Try again</a>");
    }

    // ================= ADMIN LOGIN =================
    if ($role == 'admin') {

        $stmt = $conn->prepare("SELECT id, password FROM admin WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            $id = $row['id'];
            $hashedPassword = $row['password'];

            if (!empty($hashedPassword) && password_verify($password, $hashedPassword)) {
                $_SESSION['admin_id'] = $id;
                header("Location: ../admin/dashboard.php");
                exit;
            }
        }

        die("Invalid admin credentials <a href='../html/login.html'>Try again</a>");
    }
}
?>
