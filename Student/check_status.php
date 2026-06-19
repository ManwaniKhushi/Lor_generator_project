<?php 
session_start();
  require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';
  $obj = new db();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../index.php");
    exit();
}
  
$stud_id = $_SESSION['stud_id'] ?? '';
$student_name = $_SESSION['student_name'] ?? 'Student';
 if(!$obj->check_previous_lor($stud_id)){
  echo "<script>
        alert('No previous LOR request found');
        window.location='dashboard.php';
    </script>";
    exit();
 }
 $record = $obj->get_lor_record($stud_id);
 $status = $obj->checkAdminStatus($stud_id);
 if($status == "Pending"){
    $cr_status = "ADMIN APPROVAL PENDING";
 }
 else if( $status == "Rejected") { 
  $cr_status = "REQUEST REJECTED";
 }
 else { 
    $faculty_status = $obj->check_faculty_approval_status($record['lor_id']);
    if( $faculty_status == "Pending"){
        $cr_status = "FACULTY APPROVAL PENDING";
    }
    else if ($faculty_status == "Rejected"){
        $cr_status = "REQUEST REJECTED";
    }
    else { 
        $cr_status = "REQUEST APPROVED FOR FURTHER PROCESS";
    }
 }
 if($cr_status == "ADMIN APPROVAL PENDING"){
    $class = "pending-admin";
}
elseif($cr_status == "FACULTY APPROVAL PENDING"){
    $class = "pending-faculty";
}
elseif($cr_status == "REQUEST REJECTED"){
    $class = "rejected";
}
else{
    $class = "approved";
}
$lor_file = $obj->get_generated_lor($record['lor_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Status</title>
    <link rel="stylesheet" href="style.css">
    <link rel="script" href="script.js">
</head>
<body>
     <div class="app">
    <aside class="sidebar">
      <h2 class="logo">LOR Portal</h2>
       <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="feedback.php">Feedback</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </aside>
    <main class="main">
      <header class="topbar">
        <h1>
         <?php echo $student_name; ?> 
          (ID: <?php echo $stud_id; ?>)
        </h1>
        <button id="themeBtn">🌙</button>
      </header>
    <section class="content" id="content1">
       <table>
        <h2>Student Details </h2>
        <tr>
            <td>LOR Request Id : </td>
            <td><?php echo $record['lor_id'];?></td>
        </tr>
     <tr>
        <td>Student ID : </td>
        <td><?php echo $record['stud_id'] ;?></td>
     </tr>
      <tr>
        <td>Student Name : </td>
        <td><?php echo $record['f_name'] . " " . $record['l_name'] ;?></td>
     </tr>
     <tr><td>Request Date : </td>
     <td><?php echo date("d-m-Y", strtotime($record['created_at']));?></td></tr>
       </table>
     
</section> <br>
 <section class="content" id="content1">
       <table>
        <h2>Current Status</h2>
         <tr>
            <td><div class="status-badge <?php echo $class; ?>" style="display:flex;flex-direction:row;gap:40px">
       <?php if( $cr_status ==  "REQUEST APPROVED FOR FURTHER PROCESS" && $lor_file){ ?>
        <li>LOR available for Download</li>
           <a href="../<?php echo $lor_file['file_path']; ?>" target="_blank">
    <button id="download_btn">
        DOWNLOAD LOR
    </button>
</a>
      <?php  } else {
            echo $cr_status;
            }?>
</div></td>
         </tr>
       </table>
</section>
<br>
 <section class="content" id="content1">
       <table>
        <h2>Recommended Faculty(s)</h2>
        <?php 
         $faculties = $obj->show_selected_faculties($record['lor_id']);
         if($faculties){
            echo "<tr>";
            foreach ( $faculties as $f){
                echo "<td><li>";
                echo $f['f_name']. " " . $f['l_name'];
                echo "</li></td>";
            }
             echo "</tr>";
         }
        ?>
       </table>
</section>
<br>
 <section class="content" id="content1">
       <table>
        <h2>Universties Applied For</h2>
        <tr>
           <th>University</th>
           <th>Course</th>
           <th>Country</th>
           <th>Intake</th>
        </tr>
            <?php 
            $uni = $obj->show_university($record['lor_id']);
            if($uni){
                foreach ($uni as $u){ ?>
                <tr>
                   <td><?php echo $u['name']?></td>
                   <td><?php echo $u['course']?></td>
                   <td><?php echo $u['country']?></td>
                   <td><?php echo $u['intake']?></td> 
                     </tr>  
               <?php  }
            }
            ?>
       
       </table>
</section> <br>
 <section class="content" id="content1">
       <table>
        <h2>Competitive Exams</h2>
        <tr>
           <th>Exam</th>
           <th>Score</th>
        </tr>
            <?php 
            $exams = $obj->show_exams($record['lor_id']);
            if($exams){
                foreach ($exams as $e){ ?>
                 <tr>
                   <td><?php echo $e['exam_name']?></td>
                   <td><?php echo $e['score']?></td>
                  </tr>
               <?php  }
            }
            ?>
        
       </table>
</section>
<br>
 <section class="content" id="content1">
       <table>
        <h2>Semester Records</h2>
    <tr>
        <th>Semester</th>
        <th>Attendence</th>
       <th>CGPA</th>
</tr>
      <?php 
      $semester = $obj->get_semester_records($record['lor_id']);
      if($semester){
        foreach ($semester as $s){ ?>
        <tr>
            <td><?php echo $s['sem_no'] ?></td>
            <td><?php echo $s['attendence'] ?></td>
            <td><?php echo $s['cgpa'] ?></td>
        </tr>
       <?php  }
      }
      
      ?> 
       </table>
</section>
<br>
<section class="content buttons">
    <button><a href="dashboard.php">Back</a></button>
</section>
<br>
</main>
</div>

</body>
</html>