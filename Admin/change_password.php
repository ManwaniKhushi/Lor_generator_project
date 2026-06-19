<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../index.php");
    exit();
}
require "db.php";
$obj = new db();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Change Password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="app">
    <aside class="sidebar">
      <h2 class="logo">LOR Portal</h2>
      <ul>
        <li ><a href="dashboard.php">Dashboard</a></li>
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
    <section>
        <div class="profile-wrapper">
            <div class="profile-card profile-title">
                <h2>Change Password</h2>
                <br><br>
<form action="" method="POST" class="password-form">
    <input type="password" name="password1" placeholder="Enter New Password" required>
    <input type="password" name="password2" id="pass"  placeholder="Confirm New Password" required >
    <button type="submit" name="submitbtn" class="btn btn-green">Change Password</button>
</form>
         </div>
        </div>
    </section>
    </main>
  </div>
  <script src="script.js"></script>
</body>
</html>
<?php

if(isset($_POST['submitbtn']))
{
    $p1 = trim($_POST['password1']);
    $p2 = trim($_POST['password2']);

    if(empty($p1) || empty($p2))
    {
        echo "<script>
        alert('All fields are required');
        </script>";
    }

    elseif($p1 !== $p2)
    {
        echo "<script>
        alert('Passwords do not match');
        </script>";
    }

    else
    {
        $hashedPassword = password_hash($p1, PASSWORD_DEFAULT);
        $res = $obj->change_admin_password(
            $hashedPassword, $_SESSION['admin_id']
        );

        if($res)
        {
            echo "<script>
            alert('Password Changed Successfully');
            window.location='profile.php';
            </script>";
        }
        else
        {
            echo "<script>
            alert('Something went wrong');
            </script>";
        }
    }
}
?>