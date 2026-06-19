<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../index.php");
    exit();
}

require "../Admin/db.php";
$obj = new db();
$data= $obj->get_admin();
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
      <h2 class="logo">LOR Portal</h2>
       <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li class="active"><a href="profile.php">Profile</a></li>
          <li class="dropdown dropdown-btn">
  <span>Staff</span>
  <span class="dropdown-arrow">▼</span>
  <ul class="dropdown-menu">
      <li><a href="view_staff.php">View Existing Staff </a></li>
       <li><a href="add_staff.php">Add New Staff </a></li>
     </ul>
   </li>   
        <li>Status</li>
   <li class="dropdown dropdown-btn">
  <span>Update Info</span>
  <span class="dropdown-arrow">▼</span>
  <ul class="dropdown-menu">
       <li><a href="update_faculty.php">Faculty Info</a></li>
       <li><a href="update_institute.php">Institute Info</a></li>
       <li><a href="update_department.php">Department Info</a></li>     
       <li><a href="update_courses.php">Course Info</a></li>
     </ul>
  </li>

 <li class="dropdown dropdown-btn">
  <span>Archieve</span>
  <span class="dropdown-arrow">▼</span>
  <ul class="dropdown-menu">
      <li><a href="arc_req.php">Archieve Request</a></li>
       <li><a href="past_records.php">Past Records </a></li>
     </ul>
   </li>   
        <li><a href="..\logout.php">Logout</a></li>
      </ul>
    </aside>
    <main class="main">
      <section>
       <div class="profile-wrapper">
<div class="profile-page">
    <div class="profile-card">
    <div class="profile-header">
        <div class="profile-avatar">
            <?php echo "A"; ?>
        </div>
        <div class="profile-title">
            <h2><?php echo strtoupper($data['username']); ?></h2>
            <p>Admin Profile</p>
        </div>
    </div>
    <br>
    <div class="profile-grid">
        <div class="profile-item">
            <label>Admin ID</label>
            <p><?php echo $data['admin_id'] ?></p>
        </div>
        <div class="profile-item">
            <label>Status</label>
            <p><?php echo $data['status'] ?></p>
        </div>
    <div class="profile-actions">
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