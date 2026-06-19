<?php 
require 'db.php';
 $obj = new db();
 $faculties = $obj->faculty_dropdown();
 $institutes = $obj->show_Institute();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Institute</title>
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
       <li class="active"><a href="update_institute.php">Institute Info</a></li>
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
        <h1>Update Institute Information</h1>
        <button id="themeBtn">🌙</button>
      </header>

      <section class="content">
        <form action="update_institute.php" method="post">
          <label for="faculty_name">Name of the Faculty :</label>
          <select name="faculty_id" id="faculty_name" required>
       <option value="">Choose Faculty Name</option>    
       <?php 
           foreach ($faculties as $faculty){
          ?>
            <option value="<?php echo $faculty['faculty_id']; ?>">
            <?php echo $faculty['faculty_name']?></option>
           <?php
           } 

           ?>
          </select>  
          <label for="institute_name">Institute Name:</label>
          <input type="text" id="institute_name" name="ins_name" placeholder="e.g., Smt. Chandaben Mohanbhai Patel Institute of Computer Applications" required><br><br>
          <button type="submit" name="ins_submit">Update Institute</button>
        </form>
         <h3>Existing Institutes</h3>
        <table>
          <thead>
            <tr>
              <th>Institute Name</th>
                <th>Faculty Name</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php 
           foreach($institutes as $institute)
            {
          ?>
          <tr> 
            <td><?php echo $institute['institute_name'] ?></td>
            <td><?php echo $institute['faculty_name']?></td>
            <td class="buttons"><button><a href="edit_ins.php?edit=<?php echo $institute['institute_id'];?>">Edit</a></button> <button><a href="update_institute.php?del=<?php echo $institute['institute_id'];?>">Delete</a></button></td>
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
    if (isset($_POST['ins_submit'])) {
   if (empty($_POST['faculty_id'])) {
    die("Faculty must be selected");
} else 
{
    $ins_name = trim($_POST['ins_name']);
    $facultyid = (int) $_POST['faculty_id'];
    try {
    $obj->insert_institute($ins_name, $facultyid);
    echo "Institute added successfully";
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "Institute name already exists";
    } else {
        echo $e->getMessage();
    }
}
}
  echo "<script>
window.location='update_institute.php';
</script>";exit();
}
 if (isset($_GET['del'])) {
    $delid = $_GET['del'];
    $obj->delInstitute($delid);
  echo "<script>
window.location='update_institute.php';
</script>";    exit();
}

?>
