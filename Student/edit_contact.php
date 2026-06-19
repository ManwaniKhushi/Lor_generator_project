<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='student'){
    header("Location: ../index.php");
    exit();
}

require "../Admin/db.php";
$obj = new db();
$stud_id = $_SESSION['stud_id'];
$data = $obj->get_student_request_by_email_or_id(" ",$_SESSION['stud_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Contact</title>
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
                <h2>Edit Contact Details</h2>
                <br><br>
<form action="" method="POST" class="password-form">
    <input
        type="tel"
        name="c_no"
        id="c_no"
        required
        maxlength="10"
        pattern="[0-9]{10}"
        value="<?php echo $data['c_no']; ?>">

    <input
        type="email"
        name="email"
        id="email_id"
        required
        value="<?php echo $data['email']; ?>">

    <button
        type="submit"
        name="submitbtn"
        class="btn btn-green">

        Update Contact Details

    </button>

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
if(isset($_POST['submitbtn'])){
   $email = trim($_POST['email']);
    $c_no = trim($_POST['c_no']);
        $res = $obj-> update_student_contact($stud_id,$email,$c_no);
if($res){
  echo "<script>
            alert('Contact Details Updated Successfully');
            window.location='profile.php';
            </script>";
}
else{
 echo "<script>
            alert('Something went wrong');
            </script>";
}
    }
?>
