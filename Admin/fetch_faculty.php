<?php
require 'db.php';
$obj = new db();

if (isset($_GET['department_id'])) {
    $department_id = (int) $_GET['department_id'];
    $faculties = $obj->get_faculty_by_department($department_id);
    echo "<option value=''>Choose Faculty</option>";
    if ($faculties && count($faculties) > 0) {
        foreach ($faculties as $faculty) {
            echo "<option value='" . $faculty['staff_id'] . "'>" . $faculty['f_name'] . ' ' . $faculty['l_name'] . "</option>";
        }
    } else {
        echo "<option value='' disabled>No faculty found</option>";
    }
}
?>
