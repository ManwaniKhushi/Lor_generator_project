<?php 
require 'db.php';
require 'admin_auth.php';
 $obj = new db();
 $faculties = $obj->faculty_dropdown();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Details</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
       <li class="active"><a href="add_staff.php">Add New Staff </a></li>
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

    <!-- Main -->
    <main class="main">
      <!-- Topbar -->
      <header class="topbar">
        <h1>Add Staff</h1>
        <button id="themeBtn">🌙</button>
      </header>

      <!-- Content -->
      <section class="content" id="content1">
        <form action="add_staff.php" method="post">
       <div class="form-row">
         <div class="form-group">
            <label for="faculty_name">Name of the Faculty :</label>
          <select name="faculty_id" id="faculty" required>
       <option value="">Choose Faculty </option>    
       <?php 
           foreach ($faculties as $faculty){
          ?>
            <option value="<?php echo $faculty['faculty_id'];?>">
            <?php echo $faculty['faculty_name']?></option>
           <?php
           } 
           ?>
          </select>   
         </div>  
          <div class="form-group">
          <label for="institute_name">Name of the Institute :</label>
          <select name="institute_id" id="institute" required disabled>
         <option value="">Choose Institute </option>
          </select>
            </div>  
              </div>  
             <div class="form-row">
          <div class="form-group">
          <label for="department_name">Name of the Department:</label>
          <select name="department_id" id="department" required disabled>
         <option value="">Choose Department </option>
          </select> 
            </div>  
          <div class="form-group">
             <label for="course_name">Name of the Course:</label>
         <select name="course_id" id="course" required disabled>
         <option value="">Choose Course </option>
          </select> 
     </div> 
        </div>  
             <div class="form-row"> 
          <div class="form-group">
           <label for="emp_id">Employee ID : </label>
          <input type="text" name="emp_id" id="emp_id" placeholder="e.g., 9090" required maxlength="4" >  
            </div>
            </div>  
             <div class="form-row"> 
          <div class="form-group"> 
          <label>Title:</label>
          <select name="emp_title" id="emp_title">
            <option value="">Title</option>
          <option>Dr.</option>
          <option>Prof.</option>
          <option>Mr.</option>
          <option>Ms.</option>
          <option>Mrs.</option>
          </select>
           </div>
             <div class="form-group"> 
          <label for="f_name">First Name : </label>
          <input type="text" name="f_name" id="f_name"required disabled> 
            </div>  
          <div class="form-group"> 
          <label for="l_name">Last Name : </label>
          <input type="text" name="l_name" id="l_name" required disabled> 
            </div>  
               </div>  
             <div class="form-row">
          <div class="form-group">    
           <label for="c_no">Contact Number : </label>
          <input type="tel" name="c_no" id="c_no" pattern="[0-9]{10}" maxlength="10"  required >
            </div>  
          <div class="form-group"> 
          <label for="email_id">Email ID : </label>
          <input type="email" name="email_id" id="email_id"  required >
            </div>  
               </div>  
             <div class="form-row">
          <div class="form-group">
             <label for="username">Username : </label>
          <input type="text" name="username" id="username"  disabled>  
            </div>  
          <div class="form-group">  
           <label for="password">Password : </label>
          <input type="text" name="pwd" id="pwd" disabled> 
     </div>      
        </div>  
             <div class="form-row">
          <button type="submit" name ="staff_submit">ADD FACULTY</button>
</div>
        </form>
      </section>
    </main>
  </div>
</body>
</html>
  <?php 
  if(isset($_POST['staff_submit']))
{
    $faculty_id = $_POST['faculty_id'];
    $institute_id = $_POST['institute_id'];
    $department_id = $_POST['department_id'];
    $course_id = $_POST['course_id'];

    $emp_id = $_POST['emp_id'];
    $emp_title = $_POST['emp_title'];

    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];

    $c_no = $_POST['c_no'];
    $email_id = $_POST['email_id'];

    $username = $_POST['emp_id'];
    $password = password_hash($_POST['emp_id'], PASSWORD_DEFAULT);
if($obj->check_staff_empid($emp_id)){

    echo "<script>
            alert('Employee ID already exists');
            window.location='add_staff.php';
          </script>";
    exit();
}
  if($obj->check_staff_email($email_id)){

    echo "<script>
alert('Staff with this Email ID already exists');
            window.location='add_staff.php';
          </script>";
    exit();
}   
    if($obj->insert_staff(
        $faculty_id,
        $institute_id,
        $department_id,
        $course_id,
        $emp_id,
        $emp_title,
        $f_name,
        $l_name,
        $c_no,
        $email_id,
        $username,
        $password
    )){
       echo "<script>alert('Employee Added Succesfully');</script>";
    if(!empty($email_id)){
    $subject = "Account Created - LOR Portal Login Details";
    $message = "Dear $emp_title $f_name $l_name,<br><br>
               Your account has been created in the LOR Portal.<br><br>
               <b>Login Credentials:</b><br>
               Username: <b>$emp_id</b><br>
               Password: <b>$emp_id</b> (Employee ID)<br><br>
               Please login and change your password after first login in profile section.<br><br>
               Thank you!";
    $obj->send_email($email_id, $subject, $message);
}
    }
     

} 
  ?>



