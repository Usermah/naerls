<?php
session_start();
$conn = new mysqli("localhost","root","","naerls_union");
if($conn->connect_error) die("Database error");

// Rest of your code...
require('fpdf.php');


if(!isset($_SESSION['id'])){
    die("Unauthorized access");
}

$id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM members WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("No record found");
}

$data = $result->fetch_assoc();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'NAERLS UNION REGISTRATION DETAILS',0,1,'C');
$pdf->Ln(4);

function line($text, $pdf){
    $pdf->MultiCell(0,7,$text,0,'L');
}

/* ===== REGISTRATION DETAILS ===== */
$pdf->SetFont('Arial','B',12);
line("REGISTRATION DETAILS", $pdf);
$pdf->SetFont('Arial','',12);

line("REGISTRATION NUMBER: ".$data['reg_number'], $pdf);
line("FULL NAME: ".$data['first_name']." ".$data['middle_name']." ".$data['surname'], $pdf);
line("GENDER: ".$data['gender'], $pdf);
line("DATE OF BIRTH: ".$data['dob'], $pdf);
line("PHONE: ".$data['phone'], $pdf);
line("EMAIL: ".$data['email'], $pdf);
line("NIN: ".$data['nin'], $pdf);
line("DISABILITY: ".$data['disability'], $pdf);
line("ADDRESS: ".$data['address'], $pdf);

$pdf->Ln(3);

/* ===== LOCATION ===== */
$pdf->SetFont('Arial','B',12);
line("LOCATION DETAILS", $pdf);
$pdf->SetFont('Arial','',12);

line("STATE: ".$data['state_origin'], $pdf);
line("LGA: ".$data['lga'], $pdf);
line("WARD: ".$data['ward'], $pdf);
line("LONGITUDE: ".$data['longitude'], $pdf);
line("LATITUDE: ".$data['latitude'], $pdf);

$pdf->Ln(3);

/* ===== FARM ===== */
$pdf->SetFont('Arial','B',12);
line("FARM DETAILS", $pdf);
$pdf->SetFont('Arial','',12);

line("FARM LOCATION: ".$data['farm_location'], $pdf);
line("FARM SIZE: ".$data['farm_size'], $pdf);
line("CROPS: ".$data['crops'], $pdf);
line("CLUSTER LEADER: ".$data['cluster_leader'], $pdf);

$pdf->Ln(3);

/* ===== NEXT OF KIN ===== */
$pdf->SetFont('Arial','B',12);
line("NEXT OF KIN", $pdf);
$pdf->SetFont('Arial','',12);

line("NAME: ".$data['nok_first_name']." ".$data['nok_middle_name']." ".$data['nok_surname'], $pdf);
line("RELATIONSHIP: ".$data['nok_relationship'], $pdf);
line("PHONE: ".$data['nok_phone'], $pdf);
line("ADDRESS: ".$data['nok_address'], $pdf);

$pdf->Ln(3);

/* ===== DOCUMENTS ===== */
$pdf->SetFont('Arial','B',12);
line("DOCUMENTS", $pdf);
$pdf->SetFont('Arial','',12);

$imagePath = __DIR__ . "/../uploads/" . $data['id_card_photo'];

if(!empty($data['id_card_photo']) && file_exists($imagePath)){
    $pdf->Ln(3);
    $pdf->Cell(0,7,"ID CARD IMAGE:",0,1);
    $pdf->Image($imagePath, 60, $pdf->GetY(), 90);
    $pdf->Ln(65);
} else {
    line("ID CARD IMAGE: Not uploaded", $pdf);
}

$pdf->Ln(3);

/* ===== PAYMENT ===== */
$pdf->SetFont('Arial','B',12);
line("PAYMENT", $pdf);
$pdf->SetFont('Arial','',12);

line("STATUS: ".$data['payment_status'], $pdf);
line("REGISTERED ON: ".$data['created_at'], $pdf);

/* DOWNLOAD */
$pdf->Output('D', 'NAERLS_Registration_Details.pdf');
exit;
?>
