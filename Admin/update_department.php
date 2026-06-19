<?php 
require 'db.php';
 $obj = new db();
 $faculties = $obj->faculty_dropdown();
 $departments = $obj->show_departments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Department</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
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
       <li class="active"><a href="update_department.php">Department Info</a></li>     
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
        <h1>Update Department Information</h1>
        <button id="themeBtn">🌙</button>
      </header>
      <section class="content">
        <form action="update_department.php" method="post">
          <label for="faculty_name">Name of the Faculty :</label>
          <select name="faculty_id" id="faculty" required>
       <option value="">Choose Faculty Name</option>    
       <?php 
           foreach ($faculties as $faculty){
          ?>
            <option value="<?php echo $faculty['faculty_id'];?>">
            <?php echo $faculty['faculty_name']?></option>
           <?php
           } 
           ?>
          </select>     
        <label for="institute_name">Name of the Institute :</label>
          <select name="institute_id" id="institute" required disabled>
         <option value="">Choose Institute</option>
          </select>
          <label for="department_name">Department Name:</label>
          <input type="text" id="department" name="department_name" placeholder="e.g., Department of Computer Applications" required><br><br>
          
          <label for="department_head">Department Head:</label>
          <input type="text" id="department_head" name="department_head"required ><br><br>      
          <button type="submit" name ="dep_submit">Update Department</button>
        </form>
        
          <h3>Existing Departments</h3>
        <table>
          <thead>
            <tr>
              <th>Department Name</th>
              <th>Institute Name</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php 
           foreach($departments as $department)
            {
          ?>
          <tr> 
            <td><?php echo $department['department_name']?></td>
            <td><?php echo $department['institute_name'] ?></td>
            <td class="buttons"><button><a href="edit_dept.php?edit=<?php echo $department['department_id'];?>">Edit</a></button><button><a href="update_department.php?del=<?php echo $department['department_id'];?>">Delete</a></button></td>
          </tr>
         <?php 
            }
            ?>
    </tbody>
        </table>
      </section>
    </main>
  </div>
</body>
</html>


<?php 
if (isset($_POST['dep_submit'])) {

    // validate inputs
    if (empty($_POST['department_name']) || empty($_POST['department_head'])) {
        die("Enter proper department details");
    }

    $dep_name = trim($_POST['department_name']);
    $dep_hod  = trim($_POST['department_head']);
    $institute_id = (int) $_POST['institute_id'];

    try {
        $obj->insert_department($dep_name, $dep_hod, $institute_id);
    } 
    catch (PDOException $e) {
        if ($e->getCode() == 23000) {
        } else {
            echo $e->getMessage();
        }
exit();
    }
      echo "<script>
window.location='update_department.php';
</script>";
exit();

}
 if (isset($_GET['del'])) {
    $delid = $_GET['del'];
    $obj->delDept($delid);
   echo "<script>
window.location='update_department.php';
</script>";
    exit();
}
?>






