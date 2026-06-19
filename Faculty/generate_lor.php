<?php
session_start();
require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';
require 'C:\xampp\htdocs\LOR_portal1\vendor\setasign\fpdf\fpdf.php';
$obj = new db();
$lor_id = $_GET['lor_id'] ?? '';
$data = $obj->get_lor_details($lor_id);
$staff_id = $_SESSION['faculty_id'];
$fac_data= $obj->get_fac_details($staff_id);
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFillColor(248,248,248);
$pdf->Rect(0,0,210,297,'F');
$pdf->Image(
    'C:\xampp\htdocs\LOR_portal1\assets\watermark.jpg',
    30, 
    100, 
   150  
);
$pdf->Image(
'C:\xampp\htdocs\LOR_portal1\assets\logo.jpg',15,10,25);
$pdf->SetX(35);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,20,
'CHAROTAR UNIVERSITY OF SCIENCE AND TECHNOLOGY',0,1,'C');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,$fac_data['department_name'],0,1,'C');
$pdf->Ln(5);
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,'Date: '.date('d-m-Y'),0,1,'R');
$pdf->Ln(5);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,8,'LETTER OF RECOMMENDATION',0,1,'C');
$pdf->Ln(8);
$pdf->SetFont('Arial','',12);
$text =
"To whom it may concern,

I am pleased to write this letter of recommendation for "
.$data['f_name']." ".$data['l_name'].
" (Student ID: ".$data['stud_id'].") in support of the student's application for higher studies.

During the academic period at our institution, the student has consistently demonstrated strong academic ability, commitment toward learning, and a disciplined approach to responsibilities. The student has shown sincere interest in academic work, maintained good performance, and approached coursework with dedication and professionalism.

In addition to academic competence, the student has displayed qualities such as responsibility, punctuality, teamwork, and the ability to adapt well in different academic situations. These qualities reflect a positive attitude toward learning and a strong potential for growth in higher education.

Based on the student's academic performance, character, and overall conduct, I am confident that "
.$data['f_name']." ".$data['l_name'].
" possesses the capability and determination required to succeed in further studies and contribute positively to the academic community.

I strongly recommend the student for admission to your esteemed institution. I am confident the student will continue to perform with the same sincerity and excellence in future academic pursuits.
Please feel free to contact me should any further information be required.
Sincerely,";
$pdf->MultiCell(0,6,$text
);
$pdf->Ln(22);
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,'________________________',0,1,'R');
$pdf->Cell(0,6,$fac_data['emp_title']." " .$fac_data['f_name']. " " . $fac_data['l_name'],0,1,'R');
$pdf->Cell(0,6,'Assistant Professor',0,1,'R');
$pdf->Cell(0,6,'CHAROTAR UNIVERSITY OF SCIENCE AND TECHNOLOGY',0,1,'R');
$pdf->Ln(18);

$pdf->SetFont('Arial','I',8);

$note = "Note: This document is generated digitally for student reference. For official verification, students are required to obtain faculty signature and department stamp from the help desk.";

$pdf->MultiCell(0,5,$note);
$filename = "LOR_".$lor_id.".pdf";
$path ="C:/xampp/htdocs/LOR_portal1/generated_lor/".$filename;
$pdf->Output('F',$path);
$obj->save_lor(
    $lor_id,
    "generated_lor/".$filename
);
$student_email = $data['email'] ?? '';

if(!empty($student_email)){
    $subject = "LOR Ready for Download";
    $message = "Good News! Your Letter of Recommendation (LOR) has been <b>Generated</b>.<br><br>
               You can now login and download your LOR.<br><br>
               Thank you!";
    $obj->send_email($student_email, $subject, $message);
}
echo "<script>
alert('LOR generated successfully');
window.history.back();
</script>";

exit();