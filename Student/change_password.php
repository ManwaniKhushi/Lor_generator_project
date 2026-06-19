<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='student'){
    header("Location: ../index.php");
    exit();
}

require "../Admin/db.php";
$obj = new db();
$stud_id = $_SESSION['stud_id'];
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
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="feedback.php">Feedback</a></li>
        <li><a href="../logout.php">Logout</a></li>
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
        $res = $obj->changepassword(
            $hashedPassword,
            $stud_id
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