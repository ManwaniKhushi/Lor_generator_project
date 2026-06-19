<?php
require 'db.php';
$obj = new db();

if (isset($_GET['faculty_id'])) {

    $faculty_id = (int) $_GET['faculty_id'];

    $institutes = $obj->get_institutes_by_faculty($faculty_id);
    echo '<option value="">Choose Institute</option>';

    if ($institutes) {
        foreach ($institutes as $ins) {
            echo '<option value="' . $ins['institute_id'] . '">'
                . $ins['institute_name'] .
                '</option>';
        }
    } else {
        echo '<option value="" disabled>No institutes found</option>';
    }
}
?>
