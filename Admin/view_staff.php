<?php 
 require 'db.php';
 require 'admin_auth.php';
 $obj = new db();
 if(isset($_GET['status_id']) && isset($_GET['change_to']))
{
    $staff_id = $_GET['status_id'];
    $status = $_GET['change_to'];

    $obj->change_staff_status($staff_id,$status);

    header("Location:view_staff.php");
}
$fac_id = $_GET['fac_id'] ?? '';
if(!empty($fac_id)){
  $staff = $obj->search_staff_records($fac_id);
}
else $staff = $obj->view_staff();

   if(isset($_GET['del'])){
    $delid = $_GET['del'];
    $obj->delStaff($delid);
    header('Location:view_staff.php');
    }?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Existing Staff</title>
<link rel="stylesheet" href="./style.css?v=2">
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
      <li  class="active"><a href="view_staff.php">View Existing Staff </a></li>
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
      <header class="topbar">
        <h1>Existing Staff Information</h1>
        <button id="themeBtn">🌙</button>
      </header>
      <section class="content">
        <form method="get">
          <input type="text"  name="fac_id" placeholder="Search Employee ID" value="<?php echo $_GET['fac_id']?? '';?>">
          <button type="submit">Search</button>
          <button type="submit"><a href="view_staff.php">Show All</a></button>
        </form>
        <table>
        <?php if(!$staff){?>
          <br>
          <h2>No Records Found</h2>
     <?php  }
     else { ?>
 <thead>
            <tr>
              <th>Employee ID</th>
              <th>Name</th>
              <th>Faculty</th>
              <th style="text-align:center">Status</th>
              <th style="text-align:center">Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php 
           foreach($staff as $s)
            {
          ?>
          <tr> 
            <td><?php echo $s['emp_id'] ?></td>
            <td><?php echo $s['f_name'] ." ". $s['l_name']?></td>
            <td><?php echo $s['department_name']?></td>
          <td style="text-align:center">
            <?php 
            if($s['status'] == "Active")
            {
            ?>
            <button style="background:green;color:white;width:90px">Active</button>
            <?php
            }
            else
            {
            ?>
            <button style="background:rgb(81, 3, 3);color:white;width:90px">Inactive</button>
            <?php
            }
            ?>
            </td>
            <td style="text-align:center"><?php
            if($s['status'] == "Active")
            {
            ?>
            <button id="deactivate-btn">
            <a href="view_staff.php?status_id=<?php echo $s['staff_id'];?>&change_to=Inactive">
            Deactivate
            </a>
            </button>
            <?php
            }
            else
            {
            ?>
            <button id="activate-btn"> 
            <a href="view_staff.php?status_id=<?php echo $s['staff_id'];?>&change_to=Active">
            Active
            </a>
            </button>
            <?php
            }
            ?>
            <button ><a href="view_staff.php?del=<?php echo $s['staff_id'];?>">Delete</a></button></td>
          </tr>
         <?php 
            }
            ?>
    </tbody>
     <?php } ?>   
        </table>
      </section>
    </main>
  </div>
</body>
</html>

