 <?php  
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../index.php");
    exit();
}
require "db.php";
$obj = new db();
$stud_id = $_GET['stud_id']?? "";
if(!empty($stud_id)){
  $requests = $obj->get_pending_by_id($stud_id);
}
else 
$requests = $obj->get_pending_requests();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VIEW PENDING REQUESTS</title>
<link rel="stylesheet" href="./style.css?v=2">
<script src="script.js?v=1" defer></script>
</head>
<body>

  <div class="app">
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
       <li><a href="past_records.php">Past Records </a></li>
     </ul>
   </li>   
        <li><a href="..\logout.php">Logout</a></li>
      </ul>href="..\logout.php">Logout</a></li>
      </ul>
    </aside>
    <main class="main">
      <header class="topbar">
        <h1>All Pending Requests</h1>
        <button id="themeBtn">🌙</button>
</header>
      <section class="content">
        <form method="get">
          <input type="text" name="stud_id" placeholder="Search by Student ID" value="<?php echo $_GET['stud_id']??''; ?>">
          <button type="submit">Search</button>
          <button type="submit"><a href="pending_requests.php">Show All</a></button>
        </form>
        <table>
          <?php if(!$requests){ ?>
            <br>
            <h2>No Records Found</h2>
    <?php } else { ?>  
          <thead>
            <tr>
              <th>Student ID</th>
              <th>Name</th>
              <th>Course</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
           <?php  foreach($requests as $r){?>
           <tr>
            <td><?php  echo strtoupper($r['stud_id'])?></td>
            <td><?php  echo strtoupper($r['l_name'] ." ". $r['f_name'])?></td>
            <td><?php  echo strtoupper($r['course_name'])?></td>
           <td>
         <button><a href="view_sign.php?request_id=<?php echo $r['request_id']?>">VIEW</a></button>
     <form action="update_status.php" method="POST" style="display:inline;">
    <input type="hidden" name="id" value="<?= $r['request_id'] ?>">
    <input type="hidden" name="action" value="approve">
    <button class="approve-btn">Approve</button>
  </form>
  <form action="update_status.php" method="POST" style="display:inline;">
    <input type="hidden" name="id" value="<?= $r['request_id'] ?>">
    <input type="hidden" name="action" value="reject">
    <button class="reject-btn">Reject</button>
  </form>
</td>
</tr>
        <?php  } ?>
          </tbody> 
            <?php } ?>
        </table>
      </section>
    </main>
  </div>
</body>
</html>
