<?php
require 'db.php';
$obj = new db();

if (isset($_GET['department_id'])) {

    $department_id = (int) $_GET['department_id'];

    $courses = $obj->get_courses_by_department($department_id);

    echo "<option value=''>Choose Course</option>";

    if ($courses && count($courses) > 0) {

        foreach ($courses as $course) {
            echo "<option value='" . $course['course_id'] . "'>" . $course['course_name'] . "</option>";
        }

    } else {

        echo "<option value='' disabled>No Courses Found</option>";
    }
}
?>