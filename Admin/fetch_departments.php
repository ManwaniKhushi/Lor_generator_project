<?php
require 'db.php';
$obj = new db();

if(isset($_GET['institute_id'])){

    $institute_id = (int) $_GET['institute_id'];

    $departments = $obj->get_departments_by_institute($institute_id);

    echo "<option value=''>Choose Department Name </option>";

    if($departments){
        foreach($departments as $dept){
            echo "<option value='".$dept['department_id']."'>".$dept['department_name']."</option>";
        }
    } else {
        echo "<option value='' disabled>No departments found</option>";
    }
}
?>