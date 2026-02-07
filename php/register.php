<?php
session_start();
$conn = new mysqli("localhost","root","","naerls_union");
if($conn->connect_error) die("Database error: ".$conn->connect_error);

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username or email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss",$username,$email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        die("Username or email already exists! <a href='../html/registration.html'>Go back</a>");
    }

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
    $stmt->bind_param("sss",$username,$email,$password);

    if($stmt->execute()){
        $_SESSION['id'] = $stmt->insert_id;
        header("Location: ../html/register.html");
        exit;
    } else {
        die("Registration failed: ".$stmt->error);
    }
}
?>
