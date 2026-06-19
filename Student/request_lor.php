 <?php session_start();
  require 'C:\xampp\htdocs\LOR_portal1\Admin\db.php';
  $obj = new db();
if (!isset($_SESSION['role']) || $_SESSION['role'] != "student") {
    header("Location: ../index.php");
    exit();
}
  
$stud_id = $_SESSION['stud_id'] ?? '';
if($obj->hasPendingLOR($stud_id)){
    echo "<script>
        alert('You already have a Pending / Approved LOR request. Check Status of the Previous Request');
        window.location='dashboard.php';
    </script>";
    exit();
}
$student_name = $_SESSION['student_name'] ?? 'Student';
$department_id  = $obj->get_department_id_by_stud_id($stud_id);
$_SESSION['department_id'] = $department_id ;?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <script>
const STUDENT_DEPARTMENT_ID =
<?= isset($_SESSION['department_id'])
      ? (int)$_SESSION['department_id']
      : 'null'; ?>;
      
</script>

<script src="script.js?v=1" defer></script>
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
          Welcome, <?php echo $student_name; ?> 
          (ID: <?php echo $stud_id; ?>)
        </h1>
        <button id="themeBtn">🌙</button>
      </header>

        <section class="content" id="content1">
        <form action="submit_lor_request.php" method="post" id="lorForm">
          <div id="universitiesContainer"></div>
          <button type="button" id="addUniversityBtn">+ Add University</button>
          <br><br>
          <div id="examsContainer"></div>
          <button type="button" id="addExamBtn">+ Add Competitive Exam</button>
          <br><br>
          <div id="semesterTableContainer">
            <label><b>Semester Attendance & CGPA</b></label>
            <table id="semesterTable" border="1" style="width:100%;margin-bottom:10px;text-align:center">
              <thead>
                <tr>
                  <th>Semester</th>
                  <th>Average Attendance (%)</th>
                  <th>CGPA</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="semesterTableBody">
              </tbody>
            </table>
            <button type="button" id="addSemesterRowBtn">+ Add Semester</button>
          </div>
          <br>
          <div class="form-row">
            <div class="form-group">
              <label>Select up to 3 Faculty for LOR:</label>
   <div id="facultyDropdowns">
    <div class="faculty-wrapper" style="margin-bottom: 10px;">
        <select name="faculty_ids[]" class="facultyDropdown" required>
            <option value="">Choose Faculty</option>
        </select>
    </div>
</div>
              <button type="button" id="addFacultyBtn">+ Add Faculty</button>
            </div>
          </div>
          <div class="form-row" style="margin: 18px 0 10px 0;">
            <label style="display: flex; align-items: center; gap: 8px;">
              <input type="checkbox" name="lor_consent" required style="width:18px;height:18px;">
              <span>  I require a Letter of Recommendation and hereby request permission to obtain it from the selected faculty members. I declare that the information provided by me is true and correct to the best of my knowledge.
</span>
            </label>
          </div>
          <button type="submit" name="submit">Request LOR</button>
        </form>
      </section>
    </main>
  </div>
</body>
</html>