<?php
session_start();
  require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';
  $obj = new db();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "faculty"){
    header("Location: ../index.php");
    exit();
}
$faculty_id = $_SESSION['faculty_id'];
$data = $obj->get_faculty($faculty_id);
$fac_name = $obj->get_fac_name($data['faculty_id']);
$ins_name = $obj->get_ins_name($data['institute_id']);
$dept_name = $obj->get_dept_name($data['department_id']);
$cou_name = $obj->get_cou_name($data['course_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
<link rel="stylesheet" href="style.css">

</head>
<body>

  <div class="app">
    <aside class="sidebar">
      <h2 class="logo"> LOR Portal</h2>
     <ul>
        <li ><a href="dashboard.php">Dashboard</a></li>
        <li class="active"><a href="profile.php">Profile</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </aside>
    <main class="main">
        <section>
       <div class="profile-wrapper">
<div class="profile-page">
    <div class="profile-card">
    <div class="profile-header">
        <div class="profile-avatar">
            <?php echo strtoupper(substr($data['f_name'],0,1)); ?>
        </div>

        <div class="profile-title">
            <h2><?php echo $data['emp_title'] .$data['f_name']." ".$data['l_name']; ?></h2>
            <p>Faculty Profile</p>
        </div>
    </div>

    <div class="profile-grid">

        <div class="profile-item">
            <label>Faculty ID</label>
            <p><?php echo $data['emp_id']; ?></p>
        </div>

        <div class="profile-item">
            <label>Email</label>
            <p><?php echo $data['email_id']; ?></p>
        </div>

        <div class="profile-item">
            <label>Contact</label>
            <p><?php echo $data['c_no']; ?></p>
        </div>

        <div class="profile-item">
            <label>Faculty </label>
            <p><?php echo $fac_name; ?></p>
        </div>
        <div class="profile-item">
            <label>Institute </label>
            <p><?php echo $ins_name; ?></p>
        </div>
        <div class="profile-item">
            <label>Department </label>
            <p><?php echo $dept_name; ?></p>
        </div>

        <div class="profile-item">
            <label>Course </label>
            <p><?php echo $cou_name; ?></p>
        </div>

    </div>

    <div class="profile-actions">
        <a href="edit_contact.php" class="btn btn-primary">Edit Contact</a>
        <a href="change_password.php" class="btn btn-green">Change Password</a>
    </div>

</div>
</div>

</div> 
      </section>
    </main>
  </div>
  <script src="script.js"></script>
</body>
</html>