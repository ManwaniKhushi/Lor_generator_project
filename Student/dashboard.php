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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js?v=1" defer></script>
</head>
<body>

  <div class="app">
    <aside class="sidebar">
      <h2 class="logo">LOR Portal</h2>
      <ul>
        <li class="active"><a href="dashboard.php">Dashboard</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="feedback.php">Feedback</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </aside>
    <main class="main">
      <header class="topbar">
        <h1>
          Welcome, <?php echo $student_name; ?> 
          (ID: <?php echo $stud_id; ?>)
        </h1>
        <button id="themeBtn">🌙</button>
      </header>
      <section class="cards">
       <a href="request_lor.php">
         <div class="card">
          <h3>Request LOR</h3>
          <h1 class="symbol">➔</h1>
        </div>
       </a>
         <a href="check_status.php">
         <div class="card">
          <h3>Check Status</h3>
          <h1 class="symbol">➔</h1>
        </div>
       </a>
      </section>
      <section>
        <?php if($obj->can_apply_again($_SESSION['stud_id'])) { ?>

    <button class="apply-btn">
        <a href="archive_prev.php">RE - Apply LOR</a>
    </button>

<?php } else { ?>

    <button class="disabled-btn" disabled>
        Already Applied (Wait for completion)
    </button>

<?php } ?>
      </section>
    </main>
  </div>

</body>
</html>