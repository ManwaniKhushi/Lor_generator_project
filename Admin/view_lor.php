<?php
session_start();
require 'db.php';

$obj = new db();

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../index.php");
    exit();
}

$lor_id = $_GET['lor_id'] ?? '';
$stud_id = $obj->get_stud_id($lor_id);

if(!$lor_id){
    header("Location: dashboard.php");
    exit();
}

$record = $obj->get_lor_record($stud_id);
$uni = $obj->show_university($lor_id);
$exams = $obj->show_exams($lor_id);
$semester = $obj->get_semester_records($lor_id);
$faculty_status = $obj->check_faculty_approval_status($lor_id);
if($faculty_status == "Pending"){
    $class = "pending-faculty";
}
else if ($faculty_status == "Approved"){
    $class = "approved";
}
else {
     $class = 'rejected';
}
if(empty($faculty_status)){
    $class = "pending-faculty";
    $faculty_status = "Faculty not Assigned";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View LOR</title>
    <link rel="stylesheet" href="style.css">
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

<section class="content section1">
    <h2>Student Details</h2>

    <table>
        <tr>
            <td>LOR ID</td>
            <td><?php echo $record['lor_id']; ?></td>
        </tr>

        <tr>
            <td>Student ID</td>
            <td><?php echo $record['stud_id']; ?></td>
        </tr>

        <tr>
            <td>Name</td>
            <td>
                <?php
                echo $record['f_name']." ".$record['l_name'];
                ?>
            </td>
        </tr>
         <tr><td>Request Date : </td>
     <td><?php echo date("d-m-Y", strtotime($record['created_at']));?></td></tr>
      <tr><td>Current Status: </td>
     <td style="display:flex;"><div class="status-badge <?php echo $class; ?>">
       <?php echo $faculty_status; ?>
</div></td></tr>
    </table>
</section>

<br>

<section class="content section1">
        <h2>Universties Applied For</h2>

    <table>
        <tr>
            <th>University</th>
            <th>Course</th>
            <th>Country</th>
            <th>Intake</th>
        </tr>

        <?php foreach($uni as $u){ ?>
        <tr>
            <td><?php echo $u['name']; ?></td>
            <td><?php echo $u['course']; ?></td>
            <td><?php echo $u['country']; ?></td>
            <td><?php echo $u['intake']; ?></td>
        </tr>
        <?php } ?>
    </table>
</section>

<br>

<section class="content section1">
    <h2>Competitive Exams</h2>

    <table>
        <tr>
            <th>Exam</th>
            <th>Score</th>
        </tr>

        <?php foreach($exams as $e){ ?>
        <tr>
            <td><?php echo $e['exam_name']; ?></td>
            <td><?php echo $e['score']; ?></td>
        </tr>
        <?php } ?>
    </table>
</section>

<br>

<section class="content section1 ">
    <h2>Semester Records</h2>

    <table>
        <tr>
            <th>Semester</th>
            <th>Attendance</th>
            <th>CGPA</th>
        </tr>

        <?php foreach($semester as $s){ ?>
        <tr>
            <td><?php echo $s['sem_no']; ?></td>
            <td><?php echo $s['attendence']; ?></td>
            <td><?php echo $s['cgpa']; ?></td>
        </tr>
        <?php } ?>
    </table>
</section>

<br>

<section class="content section1 buttons">
<button onclick="history.back()">⬅ Back</button>
<button style="width:150px"><a href="dashboard.php">Back to Dashboard</a></button>
</section>
</main>
</div>

</body>
</html>