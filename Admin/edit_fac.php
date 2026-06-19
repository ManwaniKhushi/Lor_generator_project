<?php  
    include 'db.php';
    $id = $_REQUEST['edit'];
    $obj = new db();
    $faculty = $obj->viewFac($id);
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Faculty</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>

  <div class="app">
    <aside class="sidebar">
      <h2 class="logo"> LOR Portal</h2>
   <ul>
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
        <h1>Edit Faculty Information</h1>
        <button id="themeBtn">🌙</button>
      </header>
      <!-- Content -->
      <section class="content">
        <form action="" method="post">
          <label for="faculty_name">Faculty Name:</label>
          <input type="text" value="<?php echo $faculty["faculty_name"];?>" id="faculty_name" name="f_name"><br><br>
          <button type="submit" name="f_submit">Save Update</button>
        </form>
      </section>
    </main>
  </div>
</body>
</html>
<?php  
if(isset($_POST['f_submit'])){
  $faculty_name = $_POST['f_name'];
  $obj->update_faculty($id,$faculty_name);
 echo "<script>
window.location='update_faculty.php';
</script>";exit();
}?>