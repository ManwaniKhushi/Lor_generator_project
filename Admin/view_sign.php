<?php
session_start();
require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';

$obj = new db();

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit();
}
$request_id = $_GET['request_id'] ?? '';
$record = $obj->get_student_by_request($request_id);
$course_name = $obj->get_course_name($record['course_id']);
if(!$request_id){
    header("Location: dashboard.php");
    exit();
}

if($record['status'] == "pending"){
    $class = "pending-faculty";
}
else if ($record['status'] == "approved"){
    $class = "approved";
}
else {
     $class = 'rejected';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Sign in Request</title>
    <link rel="stylesheet" href="style.css">
<script src="script.js?v=1" defer></script>
</head>
<body>

<div class="app">

  <aside class="sidebar">
      <h2 class="logo"> LOR Portal</h2>
      <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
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
     <section class="content section1">
    <h2>Student Details</h2>

    <table>
        <tr>
            <td>Student ID</td>
            <td><?php echo $record['stud_id']; ?></td>
        </tr>

        <tr>
            <td>Student Name</td>
            <td><?php echo $record['f_name']." ".$record['l_name'];?></td>
        </tr>

        <tr>
            <td>Course Name</td>
            <td>
                <?php
                echo $course_name;
                ?>
            </td>
        </tr>
          <tr>
            <td>Admission Year : </td>
            <td>
                <?php
                echo $record['ad_year'];;
                ?>
            </td>
        </tr>  <tr>
            <td>Passing Year : </td>
            <td>
                <?php
                echo $record['ps_year'];;
                ?>
            </td>
        </tr>
         <tr>
            <td>Status  : </td>
            <td style="display:flex;"><div class="status-badge <?php echo $class; ?>">
       <?php echo strtoupper($record['status']); ?>
</div></td>
        </tr>
         <tr>
            <td>Email Address : </td>
            <td>
                <?php
                echo $record['email'];;
                ?>
            </td>
        </tr>
         <tr><td>Request Date : </td>
     <td><?php echo date("d-m-Y", strtotime($record['created_at']));?></td></tr>
    </table>
</section>
<section class="content">
   <?php 
    if($record['status'] == "pending"){ ?>
        <form action="update_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="fac_id" id="fac_<?php echo $r['request_id']; ?>">
            <button type="submit" class="approve-btn">Approve</button>
        </form>
        <form action="update_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
            <input type="hidden" name="action" value="reject">
            <button type="submit" class="reject-btn">Reject</button>
        </form>
   <?php }
   else if ($record['status'] == "approved"){?>
   <form action="update_lor_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="fac_id" id="fac_<?php echo $r['request_id']; ?>">
            <button type="submit" class="approve-btn">Approved</button>
        </form>
        <form action="update_lor_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
            <input type="hidden" name="action" value="reject">
            <button type="submit" class="reject-btn">Reject</button>
        </form>
 <?php  }
   else { ?>
     <form action="update_lor_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="fac_id" id="fac_<?php echo $r['request_id']; ?>">
            <button type="submit" class="approve-btn">Approve</button>
        </form>
        <form action="update_lor_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['request_id']; ?>">
            <input type="hidden" name="action" value="reject">
            <button type="submit" class="reject-btn">Rejected</button>
        </form>
  <?php }
   ?>
     <div class="dash">
         <button onclick="history.back()" class="back-btn">⬅ Back</button>
         <button>
        <a href="dashboard.php">Back to Dashboard</a>
    </button>
  </div>
</section>
<br>
</main>
</div>

</body>
</html>