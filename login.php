<?php 
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: Admin/dashboard.php");
        exit();
    } elseif ($_SESSION['role'] === 'faculty') {
        header("Location: Faculty/dashboard.php");
        exit();
    } elseif ($_SESSION['role'] === 'student') {
        header("Location: Student/dashboard.php");
        exit();
    }
}
require "Admin/db.php";

$obj = new db();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // ADMIN LOGIN
    $admin = $obj->checkadmin($username);
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['role'] = "admin";
        header("Location: Admin/dashboard.php");
        exit();
    }

    // FACULTY LOGIN
  $faculty = $obj->checkfaculty($username);
    if ($faculty && password_verify($password, $faculty['password'])) {
        $_SESSION['faculty_id'] = $faculty['staff_id'];
        $_SESSION['role'] = "faculty";
        header("Location: Faculty/dashboard.php");
        exit();
    }

    // STUDENT LOGIN
    $student = $obj->checkstudent($username);
    if ($student && password_verify($password, $student['pwd'])) {

        $status = strtolower(trim($student['status']));

        if ($status == 'approved') {
            $_SESSION['stud_id'] = $student['stud_id'];
            $_SESSION['student_name'] = $student['f_name'] . " " . $student['l_name'];
            $_SESSION['student_email'] = $student['email'];
            $_SESSION['role'] = 'student';
            $_SESSION['request_id'] = $student['request_id'];
            header("Location: Student/dashboard.php");
            exit();

        } elseif ($status == 'pending') {
            echo "<script>
                    alert('Your request is still pending. Please wait for admin approval.');
                    window.location='index.php';
                  </script>";
            exit();

        } elseif ($status == 'rejected') {
            echo "<script>
                    alert('Your request has been rejected by admin.');
                    window.location='index.php';
                  </script>";
            exit();

        } else {
            echo "<script>
                    alert('Unknown account status.');
                    window.location='index.php';
                  </script>";
            exit();
        }
    }

    // LOGIN FAILED
    echo "<script>
            alert('Invalid Username or Password');
            window.location='index.php';
          </script>";
    exit();
}
?>