<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../index.php");
    exit();
}

require "db.php";

$obj = new db();

$stud_id = $_GET['stud_id'] ?? '';

if(!empty($stud_id)){
    $records = $obj->search_past_records($stud_id);
}
else{
    $records = $obj->get_all_past_records();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Records</title>
<link rel="stylesheet" href="./style.css?v=2">
<script src="script.js?v=1" defer></script>
</head>
<body>

  <div class="app">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2 class="logo"> LOR Portal</h2>
     <ul>
        <li ><a href="dashboard.php">Dashboard</a></li>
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
       <li class="active"><a href="past_records.php">Past Records </a></li>
     </ul>
   </li>   
        <li><a href="..\logout.php">Logout</a></li>
      </ul>
    </aside>
    <main class="main">
      <header class="topbar">
        <h1>All Requests</h1>
        <button id="themeBtn">🌙</button>
</header>
<section  class="content">
    <h3>
Total Archived Records :
<?php echo count($records); ?>
</h3>
    <form method="GET">

    <input type="text"
           name="stud_id"
           placeholder="Search Student ID"
           value="<?php echo $_GET['stud_id'] ?? ''; ?>">

    <button type="submit">Search</button>

   <button type="submit"><a href="past_records.php">Show All</a></button>

</form>
<table class="view-table">
 <?php if(!$records){ ?>
 <br>
    <h2>No Records Found</h2>
 <?php
  }
else{ ?>
     
<thead>
<tr>
    <th>LOR ID</th>
    <th>Student ID</th>
    <th>Student Name</th>
    <th>Faculty ID</th>
    <th>Admin Status</th>
    <th>Faculty Status</th>
    <th>Archive Date</th>
</tr>
</thead>

<tbody>

<?php foreach($records as $r){ ?>

<tr>

<td><?php echo $r['lor_id']; ?></td>

<td><?php echo strtoupper($r['stud_id']); ?></td>

<td><?php echo $r['student_name']; ?></td>

<td><?php if($r['fac_id'] == NULL){
  echo "Not Assigned";
  }
  else echo $r['fac_id']; ?></td>

<td><?php echo $r['admin_status']; ?></td>

<td><?php if($r['faculty_status'] == NULL){
  echo "Not Assigned";
  }
  else echo $r['faculty_status']; ?></td>

<td><?php echo $r['archive_date']; ?></td>
</tr>

<?php } ?>

</tbody>
<?php } ?>

</table>
</section>
</body>
</html>