<?php 
session_start();
require 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
{
 header('location:../index.php');
 exit();
}
 $obj =new db();
 if( $_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? '';
    $action = $_POST['action'] ?? '';
    if(empty($id)|| empty($action)){
          echo "<script>
                alert('Invalid request.');
                window.location='pending_requests.php';
              </script>";
        exit();
    }
    if($action == 'approve'){
        $status = "Approved";
    }
    else if($action == "reject"){;
        $status = "Rejected";
    }
    else{
          echo "<script>
                alert('Invalid action.');
window.history.back();
              </script>";
        exit();
    }
     $student = $obj->get_student_by_request($id);
    $student_email = $student['email'] ?? '';

    $result = $obj->update_request_status($id, $status);
    if($result){
         
         if($status == "Approved"){
             $subject = "Account Approved - Login Now";
             $message = "Congratulations! Your account has been <b>Approved</b> by Admin.<br><br>You can now login to the LOR Portal and apply for your Letter of Recommendation.<br><br>Username: Your Student ID<br>Password: Your Student ID<br><br>Login at: [portal-url]";
         }
         else if($status == "Rejected"){
             $subject = "Account Request Rejected";
             $message = "Your account request has been <b>Rejected</b> by Admin.<br><br>Please contact your institute admin for more details.";
         }
         
         if(!empty($student_email)){
             $obj->send_email($student_email, $subject, $message);
         }
         
         echo "<script>
                alert('Request status updated successfully.');
              window.history.back();
              </script>";
        exit();
    }
    else{
           echo "<script>
                alert('Failed to update request status.');
          window.history.back();
              </script>";
        exit();
    }
 }
  else {
    header("Location: " . $_SERVER['HTTP_REFERER']);

    exit();
}



?>