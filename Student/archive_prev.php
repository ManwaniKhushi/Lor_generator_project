<?php
session_start();
 require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';
  $obj = new db();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../index.php");
    exit();
}
$stud_id = $_SESSION['stud_id'];
$result = $obj->reapply_lor($stud_id);

if($result){
    echo "<script>
            alert('Ready for new application');
            window.location='request_lor.php';
          </script>";
}
exit();
?>