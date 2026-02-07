<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "naerls_union");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['payment_reference'])) {
        die("Payment reference missing.");
    }

    $reference = $_POST['payment_reference'];

    //PAYSTACK VERIFICATION
    $secretKey = "sk_test_6abbc63d39dadb203db8f8f2557c1b305ab8c085"; // replace later

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . rawurlencode($reference),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $secretKey,
            "Cache-Control: no-cache",
        ],
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        die("Curl error: " . curl_error($ch));
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode != 200) {
        die("Paystack HTTP Code: $httpCode Response: $response");
    }

    $result = json_decode($response);

    if (!$result) {
        die("Invalid JSON response: " . $response);
    }

    if (!$result->status) {
        die("Paystack status false: " . $response);
    }

    if ($result->data->status !== "success") {
        die("Transaction not successful: " . $result->data->status);
    }

    //SAFE FORM DATA
    $reg_number = "NAERLS-" . rand(10000,99999);

    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);

    // CHECK EMAIL MATCH
    if ($result->data->customer->email !== $email) {
        die("Payment email does not match form email.");
    }

    $service_type = $_POST['service_type'] ?? 'id_only';
    $expected_amount = ($service_type === 'id_plus_loan') ? 450000 : 150000;

    // CHECK AMOUNT MATCHES SERVICE
    if ($result->data->amount != $expected_amount) {
        die("Payment amount does not match selected service.");
    }

    $nin = preg_replace('/\D/', '', $_POST['nin'] ?? '');
    if(strlen($nin) !== 11){
        die("Invalid NIN supplied");
    }

    // GET ALL FORM DATA
    $first_name       = $_POST['first_name'] ?? '';
    $surname          = $_POST['surname'] ?? '';
    $middle_name      = $_POST['middle_name'] ?? '';
    $cooperative_name = $_POST['cooperative_name'] ?? '';
    $gender           = $_POST['gender'] ?? '';
    $state_origin     = $_POST['state_origin'] ?? '';
    $lga              = $_POST['lga'] ?? '';
    $ward             = $_POST['ward'] ?? '';
    $dob              = $_POST['dob'] ?? '';
    $phone            = $_POST['phone'] ?? '';
    $address          = $_POST['address'] ?? '';
    $disability       = $_POST['disability'] ?? '';
    $farm_location    = $_POST['farm_location'] ?? '';
    $farm_size        = $_POST['farm_size'] ?? '';
    $crops            = $_POST['crops'] ?? '';
    $longitude        = $_POST['longitude'] ?? '';
    $latitude         = $_POST['latitude'] ?? '';
    $cluster_leader   = $_POST['cluster_leader'] ?? '';
    $nok_first_name   = $_POST['nok_first_name'] ?? '';
    $nok_surname      = $_POST['nok_surname'] ?? '';
    $nok_middle_name  = $_POST['nok_middle_name'] ?? '';
    $nok_relationship = $_POST['nok_relationship'] ?? '';
    $nok_address      = $_POST['nok_address'] ?? '';
    $nok_phone        = $_POST['nok_phone'] ?? '';

// FILE UPLOADS
$uploadDir = __DIR__ . "/../uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$id_card_photo = null;

if(isset($_FILES['id_card_photo']) && $_FILES['id_card_photo']['error'] === 0) {

    $ext = pathinfo($_FILES['id_card_photo']['name'], PATHINFO_EXTENSION);
    $id_card_photo = time() . "_idcard." . $ext;

    if(move_uploaded_file($_FILES['id_card_photo']['tmp_name'], $uploadDir . $id_card_photo)) {
        // success
    } else {
        die("Failed to move uploaded file.");
    }

} else {
    die("File upload error code: " . $_FILES['id_card_photo']['error']);
}



    $payment_status = "Paid";

    $stmt = $conn->prepare("INSERT INTO members (
        reg_number, first_name, surname, middle_name, cooperative_name, gender, state_origin, lga, ward, dob,
        phone, address, disability, nin, email, farm_location, farm_size, crops, longitude, latitude,
        cluster_leader, nok_first_name, nok_surname, nok_middle_name, nok_relationship, nok_address, nok_phone,
        id_card_photo, service_type, payment_status
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "ssssssssssssssssssssssssssssss",
        $reg_number, $first_name, $surname, $middle_name, $cooperative_name, $gender, $state_origin, $lga, $ward, $dob,
        $phone, $address, $disability, $nin, $email, $farm_location, $farm_size, $crops, $longitude, $latitude,
        $cluster_leader, $nok_first_name, $nok_surname, $nok_middle_name, $nok_relationship, $nok_address, $nok_phone,
        $id_card_photo, $service_type, $payment_status
    );

    if($stmt->execute()){
        $_SESSION['reg_number'] = $reg_number;
        header("Location: success.php");
        exit();
    } else {
        die("Database error: " . $stmt->error);
    }

} else {
    header("Location: ../html/register.html");
    exit();
}
?>
