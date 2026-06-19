<?php 
session_start();

if(!isset($_SESSION['stud_id'])){
    header("Location: index.php");
    exit();
}

$username = $_SESSION['stud_id'];
$password = $_SESSION['pwd'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Request Sent</title>
    <link rel="stylesheet" href="style.css">
    <script>
// Prevent browser back navigation
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>
<style>
    a{
        font-size : 20px
    }
</style>
</head>
<body>

<div class="main">
    <h1>Student Verification Completed</h1>
    <h3>Wait for your Sign-in Request to be Approved by Admin</h3>
</div>

<div class="content">
    <form>
        <label>Username :</label>
        <input type="text" value="<?php echo $username; ?>"  disabled>
        <label>Password :</label>
        <input type="text"  value="<?php echo $password; ?>" disabled>
    </form>
    <div class="main"> <h3><a href="index.php">Login</a></h3></div>
</div>

</body>
</html>