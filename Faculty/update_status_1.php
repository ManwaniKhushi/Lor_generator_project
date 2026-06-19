<?php
session_start();
require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "faculty") {
    header('location:../index.php');
    exit();
}

$obj = new db();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'] ?? '';
    $action = $_POST['action'] ?? '';

    if (empty($id) || empty($action)) {
        echo "<script>
                alert('Invalid request.');
                window.location='pending_fac.php';
              </script>";
        exit();
    }

    if ($action == 'approve') {
        $status = "Approved";
    } elseif ($action == 'reject') {
        $status = "Rejected";
    } else {
        echo "<script>
                alert('Invalid action.');
                window.location='pending_fac.php';
              </script>";
        exit();
    }
    $student_data = $obj->get_student_record($id);
    $student = $obj->get_student_by_request($student_data['stud_id']);
    $student_email = $student['email'] ?? '';
    $result = $obj->update_faculty_status($id, $status);

    if ($result) {

        if ($status == "Rejected") {

            $subject = "LOR Request Rejected";

            $message = "
                Dear Student,<br><br>

                Your Letter of Recommendation request has been
                <b>Rejected</b> by the faculty.<br><br>

                Please contact the faculty/admin for further details.<br><br>

                Regards,<br>
                LOR Portal
            ";

            $mail_sent = $obj->send_email(
                $student_email,
                $subject,
                $message
            );
            }

        echo "<script>
                alert('Request status updated successfully.');
                   </script>";  header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
        exit();

    } else {

        echo "<script>
                alert('Failed to update request status.');
window.location=document.referrer;
              </script>";
                header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
        exit();
    }

} else {

   header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
}
?>