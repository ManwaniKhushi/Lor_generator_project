<?php  
 require 'db.php';
 $obj = new db();
 $faculty = $obj->show_faculty();
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Faculty</title>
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
       <li  class="active"><a href="update_faculty.php">Faculty Info</a></li>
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
        <h1>Update Faculty Information</h1>
        <button id="themeBtn">🌙</button>
      </header>      <section class="content">
        <form action="update_faculty.php" method="post">
          <label for="faculty_name">Faculty Name:</label>
          <input type="text" id="faculty_name" name="f_name" placeholder="e.g., Faculty of Science" required><br><br>        
          <button type="submit" name="f_submit">Save</button>
        </form>
        
        <h3>Existing Faculties</h3>
        <table class="edit_button">
          <thead>
            <tr>
              <th>Faculty Name</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php 
           foreach($faculty as $faculty1)
            {
          ?>
          <tr> 
            <td><?php echo $faculty1['faculty_name']?></td>
            <td class="buttons"><button><a href="edit_fac.php?edit=<?php echo $faculty1['faculty_id'];?>">Edit</a></button> <button><a href="update_faculty.php?del=<?php echo $faculty1['faculty_id'];?>">Delete</a></button></td>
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
 if(isset($_POST['f_submit']))
    {
       $f_name = $_POST['f_name'];
       $obj->insert_faculty($f_name);
  echo "<script>
window.location='update_faculty.php';
</script>";    }
    if(isset($_GET['del'])){
    $delid = $_GET['del'];
    $obj->delFaculty($delid);
  echo "<script>
window.location='update_faculty.php';
</script>";    }
?>
