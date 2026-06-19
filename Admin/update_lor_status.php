<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../index.php");
    exit();
}

require "db.php";
$obj = new db();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    try{
        $lor_id = $_POST['id'];
        $action = $_POST['action'];

        $student = $obj->get_student_by_lor_id($lor_id);
        $student_email = $student['email'] ?? '';

        if($action == 'approve'){
            $fac_id = $_POST['fac_id'];

            if(empty($fac_id)){
                throw new Exception("Please select faculty before approving.");
            }

            $obj->allocate_lor_to_staff($lor_id, $fac_id);
                if(!empty($student_email)){
                $subject = "LOR Allocated to Faculty";
                $message = "Your LOR request has been <b>Approved</b> by Admin and allocated to Faculty.<br><br>You will be notified when Faculty generates your LOR.";
                $obj->send_email($student_email, $subject, $message);
            }
                $faculty = $obj->get_faculty_for_email($fac_id);
                $faculty_email = $faculty['email_id'] ?? '';
                if(!empty($faculty_email)){
                $subject = "New LOR Request Assigned";
                $message = "A new LOR request has been assigned to you by Admin.<br><br>Please login and generate the LOR for the student.";
                $obj->send_email($faculty_email, $subject, $message);
            }
        }
        elseif($action == 'reject'){
            $obj->update_lor_status($lor_id, 'Rejected');
               if(!empty($student_email)){
                $subject = "LOR Request Rejected";
                $message = "Your LOR request has been <b>Rejected</b> by Admin.<br><br>Please contact Admin for more details.";
                $obj->send_email($student_email, $subject, $message);
            }
        }
      header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();

    } catch(Exception $e){
        echo "<script>alert('".$e->getMessage()."'); window.history.back();</script>";
    }
}
?>