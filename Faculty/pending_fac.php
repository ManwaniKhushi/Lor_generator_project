<?php  
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != "faculty"){
    header("Location: ../index.php");
    exit();
}
require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';
$obj = new db();
$staff_id = $_SESSION['faculty_id'];
$requests = $obj->get_all_pending_requests_for_faculty($staff_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>VIEW_REQUESTS</title>
<link rel="stylesheet" href="./style.css?v=2">
<script src="script.js?v=1" defer></script>
</head>
<body>

  <div class="app">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2 class="logo"> LOR Portal</h2>
       <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </aside>

    <main class="main">

      <header class="topbar">
        <h1>All Pending Requests</h1>
        <button id="themeBtn">🌙</button>
</header>
<section class="content">
     <table class="view-table">
          <thead>
            <tr>
              <th>LOR ID</th>
              <th>Student ID</th>
              <th>Name</th>
              <th>Allocated Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php 
          if(!$requests){?>
         <h2>No Requests Found</h2>
       <?php    }
          else {        
            foreach ($requests as $r){  
              ?> 
              <tr>
                <td><?php  echo $r['lor_request_id']?></td>
                <td><?php echo strtoupper($r['stud_id']) ?></td>
                <td><?php  echo $r['l_name'] . " " . $r['f_name']?></td>
                <td><?php echo date("d-m-y" ,strtotime($r['allocated_at']))?></td>
                <td> <?php  echo $r['faculty_status'];?></td>
        <td> <button><a href="view_lor.php?lor_id=<?php echo $r['lor_request_id']; ?>">VIEW</a></button>
        <?php 
        if($r['faculty_status'] == "Pending"){ ?>
       <form action="update_status_1.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['lor_request_id']; ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="fac_id" id="fac_<?php echo $r['lor_request_id']; ?>">
            <button type="submit" class="approve-btn">Approve</button>
        </form>

        <form action="update_status_1.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['lor_request_id']; ?>">
            <input type="hidden" name="action" value="reject">
            <button type="submit" class="reject-btn">Reject</button>
        </form>
      <?php  }
        else if ($r['faculty_status'] == "Approved"){ ?>
   <form action="update_status_1.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['lor_request_id']; ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="fac_id" id="fac_<?php echo $r['lor_request_id']; ?>">
            <button type="submit" class="approve-btn">Approved</button>
            <a href="generate_lor.php?lor_id=<?php echo $r['lor_request_id']; ?>">
           <button class="lor_btn">GENERATE LOR</button>
                </a>
        </form>
    <?php  }
        else {?>
             <form action="update_lor_status.php" method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?php echo $r['lor_request_id']; ?>">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="fac_id" id="fac_<?php echo $r['lor_request_id']; ?>">
            <button type="submit" class="approve-btn">Approve</button>
            <a href="generate_lor.php?lor_id=<?php echo $r['lor_request_id']; ?>">
           <button class="lor_btn">GENERATE LOR</button>
                </a>
        </form>
     <?php   }
        ?>
     
    </td>
</tr>
<?php } ?>
              </tr>
          </tbody>
           <?php }?>
        </table>
</section>
</main>
</div>
</body>
</html>

