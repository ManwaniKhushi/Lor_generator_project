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
    $requests = $obj->search_lor_by_student_id($stud_id);
}
else{
    $requests = $obj->get_all_lor_requests_for_admin_del();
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
      <li class="active"><a href="arc_req.php">Archieve Request</a></li>
       <li><a href="past_records.php">Past Records </a></li>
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
      <section class="content">
        <form method="GET" style="margin-bottom:20px;">
    <input type="text"
           name="stud_id"
           placeholder="Enter Student ID"
           value="<?php echo $_GET['stud_id'] ?? ''; ?>">

    <button type="submit">Search</button>
   <button type="submit"><a href="all_records.php">Show All</a></button>
</form>
  <?php   if(!$requests){ ?>
              <h2>No records found</h2>
<?php
        } else{ ?>
        <table class="view-table">
          <thead>
            <tr>
              <th>LOR ID</th>
              <th>Student ID</th>
              <th>Name</th>
              <th>Actions</th>
            </tr>
          </thead>
              <tbody>
          <?php 
            foreach ($requests as $r){  
              ?> 
              <tr>
                <td><?php  echo $r['lor_id']?></td>
                <td><?php echo strtoupper($r['stud_id']) ?></td>
                <td><?php  echo $r['l_name'] . " " . $r['f_name']?></td>
                 <td class="dash"><button ><a href="del_req.php?del_id=<?php echo $r['lor_id']?>" onclick="return confirm('Archive this LOR request? Student will be able to apply again.')">Archieve LOR Request</a></button></td>
    </td>
</tr>
<?php } ?>
              </tr>
          </tbody>
        <?php }?>
        </table>
      </section>
    </main>
  </div>
</body>
</html>

<?php
?>