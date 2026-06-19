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
  $requests = $obj->get_pending_lor_by_id($stud_id);
}
else 
$requests = $obj->get_all_lor_requests_for_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VIEW_REQUESTS</title>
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
          <button type="submit"><a href="pending_lor_requests.php">Show All</a></button>
        </form>
        <table>
             <?php if(!$requests){ ?>
            <br>
            <h2>No Records Found</h2>
    <?php } else { ?>  
          <thead>
            <tr>
              <th>LOR ID</th>
              <th>Student ID</th>
              <th>Name</th>
              <th>Department</th>
              <th>Allocate To</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php 
            foreach ( $requests as $r){  
              ?> 
              <tr>
                <td><?php  echo $r['lor_id']?></td>
                <td><?php echo strtoupper($r['stud_id']) ?></td>
                <td><?php  echo $r['l_name'] . " " . $r['f_name']?></td>
                <td> <?php echo $r['department_name'] ?></td>
              <td>
       <form action="">
         <select name="fac_options" onchange="setFaculty(this, '<?php echo $r['lor_id']; ?>')" required>
            <option value="">Select Faculty</option>
            <?php
            $faculties = $obj->get_faculty_by_id($r['lor_id']);
            foreach($faculties as $f){
            ?>
                <option value="<?php echo $f['staff_id']; ?>">
                    <?php echo $f['emp_title'] . $f['f_name'] . " " . $f['l_name']; ?>
                </option>
            <?php } ?>
        </select>
       </form>
    </td>
    <td>
      <div class="action-buttons">
         <button class="view-btn"><a href="view_lor.php?lor_id=<?php echo $r['lor_id']?>" >VIEW</a></button>
        <form action="update_lor_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['lor_id']; ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="fac_id" id="fac_<?php echo $r['lor_id']; ?>">
            <button type="submit" class="approve-btn">Approve</button>
        </form>
        <form action="update_lor_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['lor_id']; ?>">
            <input type="hidden" name="action" value="reject">
            <button type="submit" class="reject-btn">Reject</button>
        </form>
      </div>
    </td>
</tr>
<?php } ?>
              </tr>
          </tbody>
              <?php } ?>
        </table>
      </section>
    </main>
  </div>
  <script>
function setFaculty(selectElement, lorId) {
    document.getElementById('fac_' + lorId).value = selectElement.value;
}
</script>

</body>
</html>

