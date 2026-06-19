<?php  
include 'db.php';

$id = $_REQUEST['edit'];
$obj = new db();

$courses = $obj->viewCourse($id);   // current course
$departments = $obj->show_Department();

$faculties = $obj->faculty_dropdown();

$institute_selected = $obj->viewInsbydept_id($courses['department_id']);
$faculty_id1 = $institute_selected['faculty_id'];

$institutes = $obj->institutesbyid($faculty_id1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Course</title>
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
        <h1>Edit Course Information</h1>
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
    <?php if($ins['institute_id'] == $institute_selected['institute_id']) echo "selected"; ?>>
      <?php echo $ins['institute_name']; ?>
      </option>
      <?php } ?>
         </select>  <br><br>   
           <label for="department_name">Department Name:</label>
            <select name="department_id" id="department_name">
      <?php foreach($departments as $dept){ ?>
      <option value="<?php echo $dept['department_id']; ?>"
      <?php if($dept['department_id'] == $courses['department_id']) echo "selected"; ?>>
      <?php echo $dept['department_name']; ?>
      </option>
      <?php } ?>
         </select>
         <input type="hidden" name="course_id" value="<?php echo $id; ?>"> 
          <label for="course_name">Course Name:</label>
          <input type="text" id="course_name" name="course_name" value="<?php echo $courses['course_name']?>" required><br><br>
          <button type="submit" name="f_submit">Save Update</button>
        </form>
      </section>
    </main>
  </div>
</body>
</html>
<?php  
if(isset($_POST['f_submit'])){
  $course_id = $_POST['course_id'];
  $course_name = $_POST['course_name'];
  $department_id = $_POST['department_id'];
  $obj->update_course($course_id,$course_name,$department_id);
  echo "<script>
window.location='update_courses.php';
</script>";exit();
}
?>