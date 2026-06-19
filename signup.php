<?php
session_start();
if (isset($_SESSION['msg'])) {
  header("Location: request_sent.php");
  exit();
}
$form_data = $_SESSION['form_data'] ?? [];
function old($field){
    global $form_data;
    return $form_data[$field] ?? '';
}

$otp_sent = isset($_GET['otp']) && $_GET['otp']=="sent" && isset($_SESSION['otp']);

require "Admin/db.php";
$obj = new db();
$faculties = $obj->show_faculty();
$institutes = $obj->show_Institute();
if($otp_sent){ ?>
 <h2 class="message">OTP has been sent to your email!</h2>
<?php }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign in form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="sign-in-header">
  <div class="main">
     <h1>Student Sign in Form</h1>
  </div>
</div>

<div class="content">
  <form action="send_otp.php" method="POST" id="signupForm">
    <!-- Student Name -->
    <div class="form-row">
      <div class="form-group">
        <label for="f_name">First Name:</label>
        <input type="text" name="f_name" value="<?php echo old('f_name'); ?>">       
      </div>  
      <div class="form-group">
        <label for="l_name">Last Name:</label>
        <input type="text" name="l_name" value="<?php echo old('l_name'); ?>">       
      </div> 
    </div> 

    <!-- Faculty & Institute -->
    <div class="form-row">
      <div class="form-group">
        <label for="faculty_name">Faculty:</label>
        <select name="faculty_id" id="faculty" required>
          <option value="">Choose Faculty</option> 
          <?php foreach ($faculties as $faculty){ ?>
          <option value="<?php echo $faculty['faculty_id'];?>"
            <?php if(old('faculty_id') == $faculty['faculty_id']) echo "selected"; ?>>
            <?php echo $faculty['faculty_name']?>
          </option>
          <?php } ?>
        </select>   
      </div>
      <div class="form-group">
        <label for="institute_name">Institute:</label>
        <select name="institute_id" id="institute" required >
          <option value="">Choose Institute</option>
        </select>
      </div>
    </div>

    <!-- Department & Course -->
    <div class="form-row">
      <div class="form-group">
        <label for="department_name">Department:</label>
        <select name="department_id" id="department" required >
          <option value="">Choose Department</option>
        </select> 
      </div>  
      <div class="form-group">
        <label for="course_name">Course:</label>
        <select name="course_id" id="course" required >
          <option value="">Choose Course</option>
        </select> 
      </div> 
    </div>

    <!-- Student ID -->
    <div class="form-row"> 
      <div class="form-group">
        <label for="stud_id">Student ID / Roll No:</label>
        <input type="text" name="stud_id" id="stud_id" required maxlength="10" value="<?php echo old('stud_id'); ?>">  
      </div>
    </div>   

    <!-- Admission & Passing Year -->
    <div class="form-row">
      <div class="form-group">
        <label for="ad_year">Admission Year:</label>
        <select name="ad_year" id="ad_year" required>
          <option value="" disabled selected>Admission Year</option>
          <?php 
            $year = date("Y");
            $admissionyear = 2021;
            $i = $admissionyear;
            for($i=$admissionyear; $i<=$year; $i++){
          ?>
          <option value="<?php echo $i; ?>" <?php if(old('ad_year') == $i) echo "selected"; ?>>
            <?php echo $i; ?>
          </option>
          <?php } ?>
        </select> 
      </div>  
      <div class="form-group">
        <label for="ps_year">Passing Year:</label>
        <select name="ps_year" id="ps_year" required>
          <option value="" selected disabled>Passing Year</option>
          <?php 
            for($i1= 2021 ; $i1<$year; $i1++){
          ?>
          <option value="<?php echo $i1; ?>" <?php if(old('ps_year') == $i1) echo "selected"; ?>>
            <?php echo $i1; ?>
          </option>
          <?php } ?>
        </select> 
      </div> 
    </div>

    <!-- Email & Contact -->
    <div class="form-row">
      <div class="form-group">
        <label for="email" >E-mail address:</label>
        <input type="email" name="email" id="email_id" value="<?php echo old('email')?>" required>
      </div>  
      <div class="form-group">
        <label for="course_name">Contact:</label>
        <input type="tel" name="c_no" id="c_no" required maxlength="10" pattern="[0-9]{10}" value="<?php echo old('c_no'); ?>">
      </div> 
    </div> 

    <!-- Hidden Password -->
    <div class="form-group" hidden>  
      <input type="password" name="pwd" id="pwd"> 
    </div> 

    <!-- Sign Up Button -->
    <div class="form-row">
      <div class="form-group signup">
        <button type="submit" name="signup" id="signupBtn">Sign Up</button>
      </div>
    </div>
  </form>
</div>
<!-- OTP Container -->
<?php if($otp_sent){ ?>
<script>
  alert("OTP has been sent to your provided Email Address\nEnter OTP Below to Verify : ");
</script>
<div class="content form-design" id="otpContainer">
  <form action="verify_otp.php" method="POST">
    <div class="form2 form-group">
      <label>Enter OTP:</label>
      <input type="text" name="otp" maxlength="6" required>
    </div>
    <div class="form-row">
      <div class="form-group signup">
        <button name="verify">Verify OTP</button>
      </div>
    </div>
  </form>
</div><?php } ?>
<script>

console.log("JS Loaded");

document.addEventListener("DOMContentLoaded", function () {

  const otpSent = "<?php echo $otp_sent ? 'yes' : 'no'; ?>";
  const oldFaculty = "<?php echo old('faculty_id'); ?>";
  const oldInstitute = "<?php echo old('institute_id'); ?>";
  const oldDepartment = "<?php echo old('department_id'); ?>";
  const oldCourse = "<?php echo old('course_id'); ?>";

  const signupForm = document.getElementById("signupForm");
  const facultyEl = document.getElementById("faculty");
  const instituteEl = document.getElementById("institute");
  const departmentEl = document.getElementById("department");
  const courseEl = document.getElementById("course");

  // Disable institute initially
  instituteEl.disabled = true;
  departmentEl.disabled = true;
  courseEl.disabled = true;

  // FACULTY → INSTITUTE
  facultyEl.addEventListener("change", function () {

    const faculty_id = this.value;
    instituteEl.innerHTML = "<option>Choose Institute</option>";
    departmentEl.innerHTML = "<option>Choose Department</option>";
    courseEl.innerHTML = "<option>Choose Course</option>";

    if(!faculty_id){
      instituteEl.disabled = true;
      return;
    }

    instituteEl.disabled = false;

    fetch("Admin/fetch_institutes.php?faculty_id=" + faculty_id)
      .then(res => res.text())
      .then(data => {
        instituteEl.innerHTML = data;
      });

  });

  // INSTITUTE → DEPARTMENT
  instituteEl.addEventListener("change", function () {

    const institute_id = this.value;

    if(!institute_id){
      departmentEl.disabled = true;
      return;
    }

    departmentEl.disabled = false;

    fetch("Admin/fetch_departments.php?institute_id=" + institute_id)
      .then(res => res.text())
      .then(data => {
        departmentEl.innerHTML = data;
      });

  });

  // DEPARTMENT → COURSE
  departmentEl.addEventListener("change", function () {

    const department_id = this.value;

    if(!department_id){
      courseEl.disabled = true;
      return;
    }

    courseEl.disabled = false;

    fetch("Admin/fetch_courses.php?department_id=" + department_id)
      .then(res => res.text())
      .then(data => {
        courseEl.innerHTML = data;
      });

  });

  // Student ID → Password autofill
  const studID = document.getElementById("stud_id");
  const pwd = document.getElementById("pwd");

  studID.addEventListener("input", function(){
      pwd.value = this.value;
  });
  // Disable form after OTP sent
  if(otpSent === "yes" && signupForm){
    const inputs = signupForm.querySelectorAll("input, select, button");
    inputs.forEach(el => {
      if(!["otp","verify"].includes(el.name)){
        el.disabled = true;
      }
    });
  }
});

</script>
</body>
</html>