<?php 
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../index.php");
    exit();
}
require 'db.php';
$obj = new db();
 $pending_count = $obj->countPending();
 $approved_count = $obj->countApproved();
 $rejected_count = $obj->countRejected();
 $pending_lor  = $obj->countPendingLor();
 $approved_lor = $obj->countApprovedLor();
 $rejected_lor = $obj->countRejectedLor();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
<link rel="stylesheet" href="./style.css?v=2">
<script src="script.js?v=1" defer></script>
</head>
<body>

  <div class="app">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2 class="logo"> LOR Portal</h2>
      <ul>
        <li class="active"><a href="dashboard.php">Dashboard</a></li>
        <li><a href="profile.php">Profile</a></li>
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
      <!-- Topbar -->
      <header class="topbar">
        <h1>Welcome to Admin Dashboard</h1>
        <button id="themeBtn">🌙</button>
      </header>
     <h4 class="section-heading">Sign In Requests</h4>
      <section class="cards">
       <a href="pending_requests.php"> <div class="card">
          <h3>Pending</h3>
          <p><?php echo  $pending_count ?></p>
            <h1 class="symbol">➔</h1>
        </div></a>
          <a href="approved_requests.php"><div class="card">
          <h3>Approved</h3>
          <p><?php echo  $approved_count ?></p>
         <h1 class="symbol">➔</h1>
        </div></a>
      <a href="rejected_requests.php">  <div class="card">
          <h3>Rejected</h3>
          <p><?php echo  $rejected_count ?></p>
            <h1 class="symbol">➔</h1>
        </div></a>
      </section>
      <h4 class="section-heading">LOR Requests</h4>
     <?php $search = $_GET['lor_search'] ?? '';
       $lor_requests = $obj->search_lor_by_student($search); ?>
      <section class="cards">
       <a href="pending_lor_requests.php"> <div class="card">
          <h3>Pending</h3>
          <p><?php echo $pending_lor ?></p>
            <h1 class="symbol">➔</h1>
        </div></a>
          <a href="approved_lor_requests.php"><div class="card">
          <h3>Approved</h3>
          <p><?php echo  $approved_lor ?></p>
         <h1 class="symbol">➔</h1>
        </div></a>
      <a href="rejected_lor_requests.php">  <div class="card">
          <h3>Rejected</h3>
          <p><?php echo  $rejected_lor ?></p>
            <h1 class="symbol">➔</h1>
        </div></a>
      </section>
    </main>
  </div>
</body>
</html>
