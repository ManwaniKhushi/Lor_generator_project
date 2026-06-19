<?php  
    include 'db.php';
    $id = $_REQUEST['edit'];
    $obj = new db();
    $institute_selected = $obj->viewInsbydept_id($id);
    $faculty_id1 = $institute_selected['faculty_id'];
    $department = $obj->viewDept($id);
    $faculties =$obj-> faculty_dropdown();
    $institutes = $obj-> institutesbyid($faculty_id1);
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Department</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>

  <div class="app">
    <!-- Sidebar -->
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
      <header class="topbar">
        <h1>Edit Department Information</h1>
        <button id="themeBtn">🌙</button>
      </header>
      <section class="content">
        <form action="" method="post">       
        <label for="faculty_name">Name of the Faculty :</label>
        <select name="faculty_id" id="faculty">
     <?php foreach($faculties as $fac){ ?>
    <option value="<?php echo $fac['faculty_id']; ?>"
    <?php if($fac['faculty_id'] == $institute_selected['faculty_id']) echo "selected"; ?>>
    <?php echo $fac['faculty_name']; ?>
    </option>
<?php } ?>
</select> 
          <label for="institute_name">Institute Name:</label>
            <select name="institute_id" id="institute">
      <?php foreach($institutes as $ins){ ?>
      <option value="<?php echo $ins['institute_id']; ?>"
      <?php if($ins['institute_id'] == $department['institute_id']) echo "selected"; ?>>
      <?php echo $ins['institute_name']; ?>
      </option>
      <?php } ?>
         </select>  <br><br>
           <label for="department_head">Department Head:</label>
          <input type="text" id="department_head" name="department_head" value="<?php echo $department['department_hod']?>" required >  <br><br> 
            <label for="department_name">Department Name:</label>
          <input type="text" id="department_name" name="department_name" value="<?php echo $department['department_name']?>" required>
          <button type="submit" name="f_submit">Save Update</button>
        </form>
      </section>
    </main>
  </div>
</body>
</html>
<?php  
if(isset($_POST['f_submit'])){

  $department_name = $_POST['department_name'] ?? $department['department_name'];
  $institute_id    = $_POST['institute_id'] ?? $department['institute_id'];
  $hod_name        = $_POST['department_head'] ?? $department['department_hod'];

  $obj->update_department($id,$department_name,$institute_id,$hod_name);

  echo "<script>
window.location='update_department.php';
</script>";exit();
}
?>