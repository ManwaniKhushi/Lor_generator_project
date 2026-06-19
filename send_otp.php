<?php
session_start();
require 'Admin/db.php';
include "Admin/config.php";
$obj = new db();
$_SESSION['form_data'] = $_POST;

$email = $_POST['email'];
$stud_id = $_POST['stud_id'];
$pwd = $_POST['pwd'];

// CHECK DUPLICATE
if($obj->checkExists($email, $stud_id)){
    echo "<script>alert('Email or Student ID already exists!'); window.location.href='signup.php';</script>";
    exit();
}

// STORE SESSION
$_SESSION['form_data'] = $_POST;
$_SESSION['stud_id'] = $stud_id;
$_SESSION['pwd'] = $pwd;

// GENERATE OTP
$otp = rand(100000,999999); 
$_SESSION['otp'] = $otp;
$_SESSION['email'] = $email;

// MAIL CONFIG
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer();

$mail->isSMTP();
$mail->Host = "smtp.gmail.com";
$mail->SMTPAuth = true;
$mail->Username = "MAIL_USER";
$mail->Password = "MAIL_PASS";
$mail->SMTPSecure = "tls";
$mail->Port = 587;

$mail->setFrom("manvanikhushi9@gmail.com", "LOR Portal");
$mail->addAddress($email);

$mail->Subject = "OTP Verification";
$mail->Body = "Your OTP is: $otp";

if($mail->send()){
    header("Location: signup.php?otp=sent");
    exit();
}else{
    echo "Mail Error: " . $mail->ErrorInfo;
}
?>


