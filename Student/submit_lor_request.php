<?php
session_start();
 require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';
  $obj = new db();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../index.php");
    exit();
}


$con = $obj->getcon();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stud_id = $_SESSION['stud_id'] ?? '';
        $declaration = isset($_POST['lor_consent']) ? 1 : 0;
        $universities = $_POST['universities'] ?? [];
        $exams = $_POST['exams'] ?? [];
        $semesters = $_POST['semesters'] ?? [];
        $faculty_ids = array_filter($_POST['faculty_ids'] ?? []);

        if (empty($stud_id)) {
            throw new Exception("Student not logged in properly.");
        }

        if (!$declaration) {
            throw new Exception("Please accept the declaration.");
        }

        if (count($universities) < 1) {
            throw new Exception("Please add at least one university.");
        }

        if (count($semesters) < 4) {
            throw new Exception("Minimum 4 semesters are required.");
        }

        if (count($semesters) > 8) {
            throw new Exception("Maximum 8 semesters allowed.");
        }

        if (count($faculty_ids) < 1 || count($faculty_ids) > 3) {
            throw new Exception("Please select up to 3 faculties.");
        }

        if (count($faculty_ids) !== count(array_unique($faculty_ids))) {
            throw new Exception("Same faculty cannot be selected more than once.");
        }
        if($obj->hasPendingLOR($stud_id)){
       throw new Exception("You already have a pending LOR request.");
}
        $con->beginTransaction();

        $lor_request_id = $obj->insert_lor_request_master([
            'stud_id' => $_SESSION['stud_id'],
            'declaration' => $declaration,
            'status' => 'Pending'
        ]);

        $obj->insert_lor_university($lor_request_id, $universities);
        $obj->insert_lor_exams($lor_request_id, $exams);
        $obj->insert_lor_faculties($lor_request_id, $faculty_ids);
        $obj->insert_lor_semesters($lor_request_id, $semesters);
        $con->commit();
        echo "<script>
                alert('LOR request submitted successfully');
                window.location='dashboard.php';
              </script>";
        exit();

    } catch (Exception $e) {
        if ($con->inTransaction()) {
            $con->rollBack();
        }

        echo "<script>
                alert('".$e->getMessage()."');
                window.history.back();
              </script>";
        exit();
    }
}
?>