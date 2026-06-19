<?php
session_start();
require "Admin/db.php";

$obj = new db();

if (isset($_POST['verify'])) {
    $user_otp = trim($_POST['otp'] ?? '');

    if (!isset($_SESSION['otp']) || !isset($_SESSION['form_data'])) {
        $_SESSION['otp_error'] = "Session expired. Please sign up again.";
        header("Location: signup.php");
        exit;
    }

    if ($user_otp == $_SESSION['otp']) {
        $form_data = $_SESSION['form_data'];
        $email = $form_data['email'];
        $stud_id = $form_data['stud_id'];
        $student = $obj->get_student_request_by_email_or_id($email, $stud_id);
        if(!$student){
            $result = $obj->insert_student_request($form_data);
            // Always clear OTP session after handling
            unset($_SESSION['otp']);
            unset($_SESSION['form_data']);
            unset($_SESSION['otp_error']);
            if ($result) {
                header("Location:request_sent.php");
                exit;
            } else {
                $_SESSION['otp_error'] = "Something went wrong while saving request.";
                header("Location: signup.php?otp=sent");
                exit;
            }
        }
        else {
            $status = strtolower(trim($student['status']));
            // Always clear OTP session after handling
            unset($_SESSION['otp']);
            unset($_SESSION['form_data']);
            unset($_SESSION['otp_error']);
            if ($status == "pending") {
                $_SESSION['msg'] = "Your request is already submitted. Please wait for admin approval.";
                header("Location: request_sent.php");
                exit();
            } elseif ($status == "approved") {
                $_SESSION['msg'] = "Your request is already approved. Please login.";
                header("Location: index.php");
                exit();
            } elseif ($status == "rejected") {
                $_SESSION['otp_error'] = "Your request has been rejected by admin.";
                header("Location: rejected.php");
                exit();
            } else {
                $_SESSION['otp_error'] = "Unknown request status.";
                header("Location: signup.php");
                exit();
            }
        }
    } else {
        $_SESSION['otp_error'] = "Invalid OTP";
        header("Location: signup.php?otp=sent");
        exit;
    }
}
?>