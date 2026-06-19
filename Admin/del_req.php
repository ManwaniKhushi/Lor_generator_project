<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../index.php");
    exit();
}

require "db.php";
$obj = new db();

$lor_id = $_GET['del_id'] ?? '';

if(empty($lor_id)){
    echo "<script>
            alert('Invalid Request');
            window.location='all_records.php';
          </script>";
    exit();
}

try{
    $obj->archive_lor($lor_id);

    echo "<script>
            alert('LOR Request Archived Successfully');
            window.location='all_records.php';
          </script>";
    exit();

}
catch(Exception $e){

    echo "<script>
            alert('".$e->getMessage()."');
            window.location='all_records.php';
          </script>";
    exit();
}
?>