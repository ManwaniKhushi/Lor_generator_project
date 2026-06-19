<?php
session_start();
  require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';
  $obj = new db();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "faculty"){
    header("Location: ../index.php");
    exit();
}
$faculty_id = $_SESSION['faculty_id'];
 $faculty_name  =  $obj->get_faculty_name($faculty_id);
 $pending_lor  = $obj->countPendingLor_fac($faculty_id);
 $approved_lor = $obj->countApprovedLor_fac($faculty_id);
 $rejected_lor = $obj->countRejectedLor_fac($faculty_id);
 $total_assigned = $obj->countAssignedLor_fac($faculty_id);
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
      <h2 class="logo"> LOR Portal</h2>
      <ul>
        <li class="active"><a href="dashboard.php">Dashboard</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </aside>
    <main class="main">
      <header class="topbar">
         <h1>
          Welcome, <?php echo $faculty_name['emp_title'].$faculty_name['f_name']. " " . $faculty_name['l_name']; ?> 
          (ID: <?php echo $faculty_name['username']; ?>)
        </h1>
        <button id="themeBtn">🌙</button>
      </header>

          <h4 class="section-heading">Sign In Requests</h4>
      <section class="cards">
       <a href="pending_fac.php"> <div class="card">
          <h3>Pending Requests</h3>
          <p><?php echo $pending_lor;?></p>
            <h1 class="symbol">➔</h1>
        </div></a>
          <a href="approved_fac.php"><div class="card">
          <h3>Approved LORs</h3>
          <p><?php echo $approved_lor;?></p>
         <h1 class="symbol">➔</h1>
        </div></a>
      <a href="rejected_fac.php">  <div class="card">
          <h3>Rejected Requests</h3>
          <p><?php echo $rejected_lor;?></p>
            <h1 class="symbol">➔</h1>
        </div></a>
         <a href="">  <div class="card">
          <h3>Total Assigned</h3>
          <p><?php echo $total_assigned;?></p>
            <h1 class="symbol">➔</h1>
        </div></a>
      </section>
      <section>
         <div class="table content">
         <h2>Assigned LOR Requests</h2>
           <form method="get">
          <input type="text" name="stud_id" placeholder="Search by Student ID" value="<?php echo $_GET['stud_id']??''; ?>">
          <button type="submit">Search</button>
          <button type="submit"><a href="dashboard.php">Show All</a></button>
        </form>
        <?php 
        $stud_id = $_GET['stud_id']?? "";
       if(!empty($stud_id)){
       $records = $obj->get_assigned_by_id($stud_id,$faculty_id);
}
       else 
           $records = $obj->get_assigned_requests($faculty_id);
           if(!$records) echo "<br><h3>No Assigned LOR Requests</h3>";
           else { ?>
         <table class="edit_button">
          <thead>
            <tr>
              <th>LOR ID</th>
              <th>Student ID</th>
              <th>Student Name</th>
              <th>Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php 
             foreach ($records as $r){?>
               <tr>
                <td><?php  echo $r['lor_request_id']?></td>
                <td><?php  echo $r['stud_id']?></td>
                <td><?php  echo $r['f_name'] ." " . $r['l_name']?></td>
                <td><?php echo date("d-m-y" , strtotime($r['allocated_at'])) ?></td>
                <td><?php echo $r['faculty_status']?></td>
                <td>
                  <?php if($r['faculty_status'] == "Pending"){ ?>
    <form action="update_status_1.php" method="POST" style="display:inline;">
    <input type="hidden" name="id" value="<?= $r['lor_request_id'] ?>">
    <input type="hidden" name="action" value="approve">
    <button class="approve-btn">Approve</button>
    </form>
   <form action="update_status_1.php" method="POST" style="display:inline;">
    <input type="hidden" name="id" value="<?= $r['lor_request_id'] ?>">
    <input type="hidden" name="action" value="reject">
    <button class="reject-btn">Reject</button>
    </form>
                <?php  }
                  else if ( $r['faculty_status'] == "Approved"){?>
              <form action="update_status_1.php" method="POST" style="display:inline;">
    <input type="hidden" name="id" value="<?= $r['lor_request_id'] ?>">
    <input type="hidden" name="action" value="approve">
    <button class="approve-btn">Approved</button>
    </form>  <?php }
                  else { ?>
   <form action="update_status_1.php" method="POST" style="display:inline;" >
    <input type="hidden" name="id" value="<?= $r['lor_request_id'] ?>">
    <input type="hidden" name="action" value="approve">
    <button class="approve-btn">Approve</button>
    </form>
                <?php } ?>  <a href="view_lor.php?lor_id=<?php echo $r['lor_request_id']?>"><button>VIEW</button></a>
                 <?php if($r['faculty_status'] == "Approved"){?>
                <a href="generate_lor.php?lor_id=<?php echo $r['lor_request_id']; ?>">
           <button class="lor_btn">GENERATE LOR</button>
                </a>
               <?php   }?>   </td>
               </tr>
         <?php    } ?>
    </tbody>
        </table>
     <?php      }
        ?>
    </div>
      </section>
    </main>
  </div>
</body>
</html>