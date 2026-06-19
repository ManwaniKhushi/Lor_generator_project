
<?php
include "config.php";
class db
{
    private $con;
    function __construct(){
        $this->con = new PDO(DB_HOST,DB_USER,DB_PASS);
        $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    function getcon(){
        return $this->con;
    }
    function insert_admin($username, $password) {
    $sql = "INSERT INTO admin_master (username, password, status) VALUES (?, ?, 'Active')";
    $stmt = $this->con->prepare($sql);
    return $stmt->execute([$username, $password]);
}
 function insert_student_request($data){
        $hashed_pwd = password_hash($data['stud_id'], PASSWORD_DEFAULT);
    $q = "INSERT INTO student_requests 
          (uname, pwd, f_name, l_name, faculty_id, institute_id, department_id, course_id, stud_id, ad_year, ps_year, email, c_no)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $this->con->prepare($q);

    return $stmt->execute([
        $data['stud_id'] ?? null, 
        $hashed_pwd,   
        $data['f_name'] ?? null,
        $data['l_name'] ?? null,
        $data['faculty_id'] ?? null,
        $data['institute_id'] ?? null,
        $data['department_id'] ?? null,
        $data['course_id'] ?? null,
        $data['stud_id'] ?? null,
        $data['ad_year'] ?? null,
        $data['ps_year'] ?? null,
        $data['email'] ?? null,
        $data['c_no'] ?? null
    ]);
}
 public function checkExists($email, $stud_id) {
    $stmt = $this->con->prepare("SELECT * FROM student_requests  WHERE email = :email OR stud_id = :stud_id");
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':stud_id', $stud_id);
    $stmt->execute();
    if($stmt->rowCount() > 0) {
        return true;
    } else {
        return false;
    }
}
function checkadmin($username) {
    $sql = "SELECT * FROM admin_master 
            WHERE username = :username 
            AND status='Active'";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function checkfaculty($username) {
    $sql = "SELECT * FROM staff_master 
            WHERE username = :username 
            AND status='Active'";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    function insert_faculty($f_name){
        $q = "INSERT INTO faculty_master (faculty_name)  VALUES (:name)";
        $stmt = $this->con->prepare($q);
        $stmt->bindParam(':name' , $f_name);
        $stmt->execute();
    }
    function show_faculty(){
        $q = "SELECT * FROM faculty_master";
        $stmt = $this->con->prepare($q);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function delFaculty($delid){
        $q = "DELETE FROM faculty_master WHERE faculty_id = :id";
        $stmt = $this->con->prepare($q);
        $stmt->bindParam(':id',$delid);
        return $stmt->execute();
    }
  
    function update_faculty($id , $faculty_name){
            $q = "UPDATE faculty_master SET faculty_name = :name  WHERE faculty_id=:id";
            $stmt = $this->con->prepare($q);
            $stmt->bindParam(':id',$id);
            $stmt->bindParam(':name',$faculty_name);
            return $stmt->execute();
      } 
   function faculty_dropdown(){
    $q = "SELECT faculty_id, faculty_name FROM faculty_master";
       $stmt = $this->con->prepare($q);
       $stmt->execute();
       return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function insert_institute($ins_name , $facultyid){
       $q = "INSERT INTO institute_master (institute_name , faculty_id) values (:institute_name , :faculty_id)";
       $stmt = $this->con->prepare($q);
       $stmt->bindValue(':institute_name', $ins_name, PDO::PARAM_STR);
        $stmt->bindParam(':faculty_id' , $facultyid);
       return $stmt->execute();
    }
    function show_Institute(){
        $q = "SELECT institute_name ,institute_id,  faculty_name FROM institute_master join faculty_master on institute_master.faculty_id = faculty_master.faculty_id";
        $stmt = $this->con->prepare($q);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function delInstitute($delid){
        $q = "DELETE FROM institute_master WHERE institute_id = :id";
        $stmt = $this->con->prepare($q);
        $stmt->bindParam(':id',$delid);
        return $stmt->execute();
    }
  function get_institutes_by_faculty($faculty_id){
    $q = "SELECT institute_id, institute_name
          FROM institute_master
          WHERE faculty_id = :fid";
    $stmt = $this->con->prepare($q);
    $stmt->bindValue(':fid', $faculty_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function viewIns($id){
     $q = "SELECT * FROM institute_master WHERE institute_id = :id";
            $stmt = $this->con->prepare($q);
            $stmt->bindParam(':id',$id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
}
function update_institute($ins_id , $ins_name , $f_id){
       $q = "UPDATE institute_master SET institute_name = :name,faculty_id = :f_id WHERE institute_id=:id";
            $stmt = $this->con->prepare($q);
            $stmt->bindParam(':id',$ins_id);
            $stmt->bindParam(':f_id',$f_id);
            $stmt->bindParam(':name',$ins_name);
            return $stmt->execute();
}

  function insert_department($dep_name, $dep_hod ,$institute_id){
       $q = "INSERT INTO department_master (department_name ,department_hod, institute_id ) values (:department_name,:department_hod, :institute_id )";
       $stmt = $this->con->prepare($q);
        $stmt->bindParam(':department_name',$dep_name);
        $stmt->bindParam(':department_hod',$dep_hod);
        $stmt->bindParam(':institute_id',$institute_id);
        $stmt->execute();
       }

function show_departments()
{
    $q = "SELECT d.department_name,
                 i.institute_name , d.department_id
          FROM department_master d
          JOIN institute_master i
          ON d.institute_id = i.institute_id order by d.department_name";

    $stmt = $this->con->prepare($q);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

 function delDept($delid){
     $q = "DELETE FROM department_master WHERE department_id = :id";
        $stmt = $this->con->prepare($q);
        $stmt->bindParam(':id',$delid);
        return $stmt->execute();
 }
  function viewFac($id){
     $q = "SELECT * FROM faculty_master WHERE faculty_id = :id";
            $stmt = $this->con->prepare($q);
            $stmt->bindParam(':id',$id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
 }
  function viewDept($id){
    $q = "Select * from department_master where department_id = :id";
      $stmt = $this->con->prepare($q);
            $stmt->bindParam(':id',$id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
  }
  function update_department($id,$department_name,$institute_id,$hod_name){
     $q = "UPDATE department_master SET department_name = :name,institute_id = :i_id ,department_hod = :hod_name WHERE department_id=:id";

            $stmt = $this->con->prepare($q);
            $stmt->bindParam(':id',$id);
            $stmt->bindParam(':i_id',$institute_id);
            $stmt->bindParam(':name',$department_name);
            $stmt->bindParam(':hod_name', $hod_name);
            return $stmt->execute();
  }


 function get_departments_by_institute($institute_id){

    $q = "SELECT * FROM department_master WHERE institute_id = :id";
    $stmt =$this->con->prepare($q);
    $stmt->bindParam(':id' , $institute_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 function get_courses_by_department($department_id){
   $q = "SELECT * FROM course_master WHERE department_id = :id";
    $stmt =$this->con->prepare($q);
    $stmt->bindParam(':id' , $department_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }

   function showCourses(){
    $q = "select c.course_id , c.course_name , d.department_name from course_master c join department_master d on c.department_id = d.department_id";
    $stmt = $this->con->prepare($q);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
   }
   function insert_course($course_name , $department_id){
      $q = "INSERT INTO course_master (course_name , department_id) values (:course_name , :department_id)";
      $stmt = $this->con->prepare($q);
      $stmt->bindParam(':course_name' , $course_name);
      $stmt->bindPAram(':department_id', $department_id);
      $stmt->execute();
   }
   function delCourse($delid){
     $q = "DELETE FROM course_master WHERE course_id = :id";
        $stmt = $this->con->prepare($q);
        $stmt->bindParam(':id',$delid);
        return $stmt->execute();
   }
 function update_course($id,$course_name,$department_id){

$q = "UPDATE course_master 
      SET course_name = :name,
          department_id = :d_id
      WHERE course_id = :id";
$stmt = $this->con->prepare($q);
$stmt->bindParam(':id',$id);
$stmt->bindParam(':d_id',$department_id);
$stmt->bindParam(':name',$course_name);
$stmt->execute();
}
   function show_department(){
     $q = "SELECT department_name ,department_id,  institute_name FROM department_master join institute_master on department_master.institute_id = institute_master.institute_id";
        $stmt = $this->con->prepare($q);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
   }
   function viewCourse($id){
      $q = "Select * from course_master where course_id = :id";
      $stmt = $this->con->prepare($q);
            $stmt->bindParam(':id',$id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
   }
    function viewInsbydept_id($id){
$q = "SELECT i.institute_id,
             i.institute_name,
             i.faculty_id
      FROM institute_master i
      JOIN department_master d
      ON d.institute_id = i.institute_id
      WHERE d.department_id = :id";

         $stmt = $this->con->prepare($q);
            $stmt->bindParam(':id',$id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
    }


 function institutesbyid($faculty_id){

  $q = "SELECT institute_id, institute_name
      FROM institute_master
      WHERE faculty_id = :fid";

$stmt = $this->con->prepare($q);
$stmt->bindParam(':fid',$faculty_id);
$stmt->execute();

return $stmt->fetchAll(PDO::FETCH_ASSOC);

}
function check_staff_email($email_id){

    $sql = "SELECT staff_id
            FROM staff_master
            WHERE email_id = :email";

    $stmt = $this->con->prepare($sql);

    $stmt->bindParam(':email',$email_id);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function check_staff_empid($emp_id){

    $sql = "SELECT staff_id
            FROM staff_master
            WHERE emp_id = :emp_id";

    $stmt = $this->con->prepare($sql);

    $stmt->bindParam(':emp_id', $emp_id);

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function insert_staff($faculty_id,$institute_id,$department_id,$course_id,$emp_id,$emp_title,$f_name,$l_name,$c_no,$email_id,$username,$password)
{
    $check = "SELECT emp_id FROM staff_master WHERE emp_id = :emp_id";
    $stmt = $this->con->prepare($check);
    $stmt->bindParam(':emp_id',$emp_id);
    $stmt->execute();

    if($stmt->rowCount() > 0){
      echo "<script>
Swal.fire({
icon: 'error',
title: 'Employee ID already exists',
showConfirmButton: true
});
</script>";
        return false;
    }

    $q = "INSERT INTO staff_master
    (faculty_id,institute_id,department_id,course_id,emp_id,emp_title,f_name,l_name,c_no,email_id,username,password)
    VALUES
    (:faculty_id,:institute_id,:department_id,:course_id,:emp_id,:emp_title,:f_name,:l_name,:c_no,:email_id,:username,:password)";

    $stmt = $this->con->prepare($q);

    $stmt->bindParam(':faculty_id',$faculty_id);
    $stmt->bindParam(':institute_id',$institute_id);
    $stmt->bindParam(':department_id',$department_id);
    $stmt->bindParam(':course_id',$course_id);

    $stmt->bindParam(':emp_id',$emp_id);
    $stmt->bindParam(':emp_title',$emp_title);

    $stmt->bindParam(':f_name',$f_name);
    $stmt->bindParam(':l_name',$l_name);

    $stmt->bindParam(':c_no',$c_no);
    $stmt->bindParam(':email_id',$email_id);

    $stmt->bindParam(':username',$username);
    $stmt->bindParam(':password',$password);

    $stmt->execute();
    return true;
}

function view_staff()
{
    $sql = "SELECT s.*, d.department_name
            FROM staff_master s
            LEFT JOIN department_master d 
            ON s.department_id = d.department_id
            ORDER BY s.department_id ASC";
    $stmt = $this->con->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function change_staff_status($staff_id, $status)
{
    $sql = "UPDATE staff_master 
            SET status = :status 
            WHERE staff_id = :staff_id";

    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':staff_id', $staff_id);
    return $stmt->execute();
    }
       function delStaff($delid){
        $q = "DELETE FROM staff_master WHERE staff_id = :id";
        $stmt = $this->con->prepare($q);
        $stmt->bindParam(':id',$delid);
        return $stmt->execute();
    }
  function get_student_request_by_email_or_id($email, $stud_id) {
    $q = "SELECT * FROM student_requests
          WHERE email = :email OR stud_id = :stud_id 
          LIMIT 1";
    $stmt = $this->con->prepare($q);
    $stmt->execute([
        ':email' => $email,
        ':stud_id' => $stud_id
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
 function get_pending_requests(){
    $q = "SELECT  request_id, stud_id , f_name , l_name , status , c.course_name FROM student_requests s 
    join course_master c on s.course_id = c.course_id 
          WHERE status = 'pending'
          ORDER BY created_at DESC";

    $stmt = $this->con->prepare($q);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
  function get_pending_by_id($stud_id){
     $q = "SELECT  request_id, stud_id , f_name , l_name , status , c.course_name FROM student_requests s 
    join course_master c on s.course_id = c.course_id 
          WHERE status = 'pending' and stud_id like :id
          ORDER BY created_at DESC";

    $stmt = $this->con->prepare($q);
    
 $stmt->execute([
        ':id' => "%$stud_id%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  function get_approved_by_id($stud_id){
       $q = "SELECT  request_id, stud_id , f_name , l_name , status , c.course_name FROM student_requests s 
    join course_master c on s.course_id = c.course_id 
          WHERE status = 'approved' and stud_id like :id
          ORDER BY created_at DESC";

    $stmt = $this->con->prepare($q);
    
 $stmt->execute([
        ':id' => "%$stud_id%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
 function get_rejected_by_id($stud_id){
       $q = "SELECT  request_id, stud_id , f_name , l_name , status , c.course_name FROM student_requests s 
    join course_master c on s.course_id = c.course_id 
          WHERE status = 'rejected' and stud_id like :id
          ORDER BY created_at DESC";

    $stmt = $this->con->prepare($q);
    
 $stmt->execute([
        ':id' => "%$stud_id%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
 function search_pending_requests($stud_id)
{
    $sql = "SELECT lr.lor_id,
                   lr.stud_id,
                   s.f_name,
                   s.l_name,
                   c.course_name
            FROM lor_requests_master lr
            JOIN student_requests s ON lr.stud_id = s.stud_id
            JOIN course_master c ON s.course_id = c.course_id
            WHERE lr.status = 'pending'
            AND s.stud_id LIKE :stud_id";

    $stmt = $this->con->prepare($sql);

    $stmt->execute([
        ':stud_id' => "%$stud_id%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 function search_approved_requests($stud_id)
{
    $sql = "SELECT lr.lor_id,
                   lr.stud_id,
                   s.f_name,
                   s.l_name,
                   c.course_name
            FROM lor_requests_master lr
            JOIN student_requests s ON lr.stud_id = s.stud_id
            JOIN course_master c ON s.course_id = c.course_id
            WHERE lr.status = 'approved'
            AND lr.stud_id LIKE :stud_id";

    $stmt = $this->con->prepare($sql);

    $stmt->execute([
        ':stud_id' => "%$stud_id%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function update_request_status($request_id, $status){
    $sql = "UPDATE student_requests 
            SET status = :status 
            WHERE request_id = :request_id";

    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":status" , $status);
    $stmt->bindParam(":request_id" , $request_id);
    return $stmt->execute();
}
  function countPending(){
    $q = "SELECT COUNT(*) as total FROM student_requests WHERE status = 'Pending'";
    $stmt = $this->con->prepare($q);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'];
}
function countApproved(){
    $q = "SELECT COUNT(*) as total FROM student_requests WHERE status = 'approved'";
    $stmt = $this->con->prepare($q);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'];
}
function countRejected(){
  $q = "SELECT COUNT(*) as total FROM student_requests WHERE status = 'rejected'";
    $stmt = $this->con->prepare($q);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'];
}
 function get_approved_requests(){
    $q = "SELECT  request_id, stud_id , f_name , l_name , status , c.course_name FROM student_requests s 
    join course_master c on s.course_id = c.course_id 
          WHERE status = 'approved'
          ORDER BY created_at DESC";

    $stmt = $this->con->prepare($q);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function get_rejected_requests(){
   $q = "SELECT  request_id, stud_id , f_name , l_name , status , c.course_name FROM student_requests s 
    join course_master c on s.course_id = c.course_id 
          WHERE status = 'rejected'
          ORDER BY created_at DESC";

    $stmt = $this->con->prepare($q);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);   
}

function checkstudent($username) {
    $sql = "SELECT * FROM student_requests 
            WHERE uname = :username";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
        function get_department_id_by_stud_id($stud_id) {
            $stmt = $this->con->prepare("SELECT department_id FROM student_requests WHERE stud_id = :stud_id LIMIT 1");
            $stmt->bindParam(':stud_id', $stud_id);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? $row['department_id'] : null;
        }
    function get_faculty_by_department($department_id) {
        $q = "SELECT staff_id, f_name, l_name FROM staff_master WHERE department_id = :department_id AND status = 'Active'";
        $stmt = $this->con->prepare($q);
        $stmt->bindParam(':department_id', $department_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function insert_lor_request_master($data){
    $q = "INSERT INTO lor_requests_master (stud_id, declaration, status)
          VALUES (?, ?, ?)";
    $stmt = $this->con->prepare($q);
    $stmt->execute([
        $data['stud_id'],
        $data['declaration'],
        $data['status']
    ]);
    return $this->con->lastInsertId();
}
  function insert_lor_university($lor_request_id, $universities){
    $q = "INSERT INTO university_details_master
          (lor_id, name, course, country, intake)
          VALUES (?, ?, ?, ?, ?)";

    $stmt = $this->con->prepare($q);

    foreach($universities as $uni){
        $stmt->execute([
            $lor_request_id,
            $uni['name'] ?? null,
            $uni['course'] ?? null,
            $uni['country'] ?? null,
            $uni['intake'] ?? null
        ]);
    }
}
function insert_lor_exams($lor_request_id, $exams){
    $q = "INSERT INTO exam_details_master
          (lor_id, exam_name, score)
          VALUES (?, ?, ?)";

    $stmt = $this->con->prepare($q);

    foreach($exams as $exam){
        if(!empty($exam['name']) && $exam['score'] !== ''){
            $stmt->execute([
                $lor_request_id,
                $exam['name'],
                $exam['score']
            ]);
        }
    }
}
 function insert_lor_faculties($lor_request_id, $faculty_ids){
    $q = "INSERT INTO faculty_request_master
          (lor_id, staff_id)
          VALUES (?, ?)";

    $stmt = $this->con->prepare($q);

    foreach($faculty_ids as $fid){
        if(!empty($fid)){
            $stmt->execute([
                $lor_request_id,
                $fid
            ]);
        }
    }
}
 function insert_lor_semesters($lor_request_id, $semesters){
    $q = "INSERT INTO semester_data_master
          (lor_id, sem_no, attendence, cgpa)
          VALUES (?, ?, ?, ?)";

    $stmt = $this->con->prepare($q);

    foreach($semesters as $sem){
        $stmt->execute([
            $lor_request_id,
            $sem['number'] ?? null,
            $sem['attendance'] ?? null,
            $sem['cgpa'] ?? null
        ]);
    }
}
function hasPendingLOR($stud_id){

    $q = "SELECT COUNT(*) as total 
          FROM lor_requests_master 
          WHERE stud_id = :si 
          AND (status = 'Pending' OR status = 'Approved')";

    $stmt = $this->con->prepare($q);
    $stmt->bindParam(":si", $stud_id);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row['total'] > 0;
}
function get_all_lor_requests_for_admin() {

    $q = "SELECT 
            l.lor_id,
            s.stud_id,
            s.f_name,
            s.l_name,
            s.department_id,
            d.department_name,
            l.status,
            l.created_at
          FROM lor_requests_master l
          LEFT JOIN student_requests s 
              ON l.stud_id = s.stud_id
          LEFT JOIN department_master d 
              ON s.department_id = d.department_id
          WHERE l.status = 'Pending'
          ORDER BY l.created_at DESC";

    $stmt = $this->con->prepare($q);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function get_pending_lor_by_id($stud_id){
     $q = "SELECT 
                l.lor_id,
                s.stud_id,
                l.status,
                l.created_at,
                s.f_name,
                s.l_name,
                d.department_name
          FROM lor_requests_master l
          LEFT JOIN student_requests s 
                 ON l.stud_id = s.request_id
          LEFT JOIN department_master d 
                 ON s.department_id = d.department_id
          WHERE l.status = 'Pending' and l.stud_id like :id
          ORDER BY l.created_at DESC";

    $stmt = $this->con->prepare($q);
   $stmt->execute([
        ':id' => "%$stud_id%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function get_all_lor_requests_for_admin_del() {
    $q = "SELECT 
                l.lor_id,
                s.stud_id,
                l.status,
                l.created_at,
                s.f_name,
                s.l_name,
                d.department_name
          FROM lor_requests_master l
          LEFT JOIN student_requests s 
                 ON l.stud_id = s.stud_id
          LEFT JOIN department_master d 
                 ON s.department_id = d.department_id
          ORDER BY l.created_at DESC";

    $stmt = $this->con->prepare($q);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
   function get_faculty_by_id($id){
    $q = "SELECT s.staff_id , e.emp_title , e.f_name , e.l_name  from faculty_request_master s join staff_master e on s.staff_id = e.staff_id where s.lor_id = :id";
    $stmt = $this->con->prepare($q);
    $stmt->bindParam(':id' , $id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
   }
  function allocate_lor_to_staff($lor_request_id, $staff_id){
    $check = "SELECT * FROM lor_allocation_master WHERE lor_request_id = ?";
    $stmt = $this->con->prepare($check);
    $stmt->execute([$lor_request_id]);

    if($stmt->rowCount() > 0){
        throw new Exception("This request is already allocated.");
    }
    $q = "INSERT INTO lor_allocation_master (lor_request_id, staff_id) 
          VALUES (?, ?)";
    $stmt = $this->con->prepare($q);
    $stmt->execute([$lor_request_id, $staff_id]);

    $q2 = "UPDATE lor_requests_master 
           SET status = 'Approved' 
           WHERE lor_id = ?";
    $stmt2 = $this->con->prepare($q2);
    $stmt2->execute([$lor_request_id]);
}
 function countPendingLor(){
    $q = "SELECT COUNT(*) as total FROM lor_requests_master WHERE status = 'Pending'";
    $stmt = $this->con->prepare($q);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'];
 }
  function countApprovedLor(){
  $q = "SELECT COUNT(*) as total FROM lor_requests_master WHERE status = 'Approved'";
    $stmt = $this->con->prepare($q);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'];
  }
function countRejectedLor(){
     $q = "SELECT COUNT(*) as total FROM lor_requests_master WHERE status = 'Rejected'";
    $stmt = $this->con->prepare($q);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'];
}
 function get_approved_lor_requests() {
    $q = "SELECT 
                l.lor_id ,
                l.stud_id,
                s.l_name AS student_l_name,
                s.f_name AS student_f_name,
                d.department_name,
                l.created_at,
                sm.l_name AS faculty_l_name,
                sm.f_name AS faculty_f_name
          FROM lor_requests_master l
          LEFT JOIN student_requests s 
                 ON l.stud_id = s.stud_id
          LEFT JOIN department_master d 
                 ON s.department_id = d.department_id
          LEFT JOIN lor_allocation_master al 
                 ON l.lor_id = al.lor_request_id
          LEFT JOIN staff_master sm 
                 ON al.staff_id = sm.staff_id
          WHERE l.status = 'Approved'";

    $stmt = $this->con->prepare($q);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function get_approved_lor_by_id($stud_id){
      $q = "SELECT 
                l.lor_id ,
                l.stud_id,
                s.l_name AS student_l_name,
                s.f_name AS student_f_name,
                d.department_name,
                l.created_at,
                sm.l_name AS faculty_l_name,
                sm.f_name AS faculty_f_name
          FROM lor_requests_master l
          LEFT JOIN student_requests s 
                 ON l.stud_id = s.stud_id
          LEFT JOIN department_master d 
                 ON s.department_id = d.department_id
          LEFT JOIN lor_allocation_master al 
                 ON l.lor_id = al.lor_request_id
          LEFT JOIN staff_master sm 
                 ON al.staff_id = sm.staff_id
          WHERE l.status = 'Approved' and l.stud_id like :id";

    $stmt = $this->con->prepare($q);
   $stmt->execute([
        ':id' => "%$stud_id%"]);    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function get_rejected_lor_requests(){
$q = "SELECT 
        l.stud_id,
        s.f_name,
        s.l_name,
        l.created_at,
        d.department_name
      FROM lor_requests_master l 
      LEFT JOIN student_requests s 
             ON l.stud_id = s.stud_id 
      LEFT JOIN department_master d 
             ON s.department_id = d.department_id 
      WHERE l.status = 'Rejected'";
     
    $stmt = $this->con->prepare($q);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function  get_rejected_lor_by_id($stud_id){
      $q = "SELECT 
                l.lor_id ,
                l.stud_id,
                s.l_name AS student_l_name,
                s.f_name AS student_f_name,
                d.department_name,
                l.created_at,
                sm.l_name AS faculty_l_name,
                sm.f_name AS faculty_f_name
          FROM lor_requests_master l
          LEFT JOIN student_requests s 
                 ON l.stud_id = s.stud_id
          LEFT JOIN department_master d 
                 ON s.department_id = d.department_id
          LEFT JOIN lor_allocation_master al 
                 ON l.lor_id = al.lor_request_id
          LEFT JOIN staff_master sm 
                 ON al.staff_id = sm.staff_id
          WHERE l.status = 'Rejected' and l.stud_id like :id";

    $stmt = $this->con->prepare($q);
   $stmt->execute([
        ':id' => "%$stud_id%"]);    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function update_lor_status($id, $status){
       $sql = "UPDATE lor_requests_master 
            SET status = :status 
            WHERE lor_id = :id";
    $stmt = $this->con->prepare($sql);
    return $stmt->execute([
        ':status' => $status,
        ':id' => $id
    ]);
}
 function check_previous_lor($stud_id){

    $sql = "SELECT COUNT(*) AS total
            FROM lor_requests_master
            WHERE stud_id = :si";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":si", $stud_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return isset($row['total']) && $row['total'] > 0;
}
function get_lor_record($stud_id){
    $sql = "SELECT lor_id , s.stud_id , f_name , l_name  , l.created_at ,s.status from lor_requests_master l right join student_requests s on l.stud_id  = s.stud_id WHERE l.stud_id = :si";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":si", $stud_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
 function checkAdminStatus($stud_id){
    $sql = "SELECT status from lor_requests_master where stud_id = :si";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":si", $stud_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['status'];
 }
 function check_faculty_approval_status($lor_id){
    $sql = "SELECT faculty_status from lor_allocation_master where lor_request_id = :id";
     $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
   return $row['faculty_status'] ?? null;
 }
 function show_selected_faculties($lor_id){
  $sql = " SELECT f_name , l_name from staff_master s join faculty_request_master l on s.staff_id = l.staff_id where l.lor_id = :id";
     $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
 function show_university($lor_id){
    $sql = "SELECT * from university_details_master where lor_id = :id";
       $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
 function show_exams($lor_id){
     $sql = "SELECT * from exam_details_master where lor_id = :id";
       $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
 function get_semester_records($lor_id){
      $sql = "SELECT * from semester_data_master where lor_id = :id";
       $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }
  function get_faculty_name($faculty_id){
    $sql = "SELECT * from staff_master where staff_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $faculty_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
  function get_assigned_requests($faculty_id){
$sql = "SELECT l.lor_request_id,s.f_name,s.l_name, s.stud_id, l.faculty_status, l.allocated_at
  FROM lor_allocation_master l JOIN lor_requests_master lr   ON lr.lor_id = l.lor_request_id JOIN student_requests s ON s.stud_id = lr.stud_id WHERE l.staff_id = :id ORDER BY l.allocated_at ASC";
   $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $faculty_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  function get_assigned_by_id($stud_id,$faculty_id){
$sql = "SELECT l.lor_request_id,s.f_name,s.l_name, s.stud_id, l.faculty_status, l.allocated_at
  FROM lor_allocation_master l JOIN lor_requests_master lr   ON lr.lor_id = l.lor_request_id JOIN student_requests s ON s.stud_id = lr.stud_id WHERE l.staff_id = :id and lr.stud_id like :sid ORDER BY l.allocated_at ASC";
   $stmt = $this->con->prepare($sql);
  $stmt->execute([
        ':id'  => $faculty_id,
        ':sid' => "%".$stud_id."%"
    ]);
          return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
  function get_student_record($id){
    $sql = "SELECT * from lor_requests_master where lor_id = :id";
     $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
 function update_faculty_status($id, $status){
    $sql = "UPDATE lor_allocation_master
            SET faculty_status = :st
            WHERE lor_request_id = :id";

    $stmt = $this->con->prepare($sql);

    $stmt->bindParam(":st", $status);
    $stmt->bindParam(":id", $id);

    return $stmt->execute();
}
 function get_stud_id($lor_id){
    $sql = "SELECT stud_id FROM lor_requests_master where lor_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();
    $row =  $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['stud_id'];
 }
 function countPendingLor_fac($faculty_id){

    $sql = "SELECT COUNT(*) AS total
            FROM lor_allocation_master
            WHERE staff_id = :id
            AND faculty_status = 'Pending'";

    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $faculty_id);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row['total'];
}

function countApprovedLor_fac($faculty_id){

    $sql = "SELECT COUNT(*) AS total
            FROM lor_allocation_master
            WHERE staff_id = :id
            AND faculty_status = 'Approved'";

    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $faculty_id);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row['total'];
}

function countRejectedLor_fac($faculty_id){

    $sql = "SELECT COUNT(*) AS total
            FROM lor_allocation_master
            WHERE staff_id = :id
            AND faculty_status = 'Rejected'";

    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $faculty_id);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row['total'];
}
function countAssignedLor_fac($faculty_id){

    $sql = "SELECT COUNT(*) AS total
            FROM lor_allocation_master
            WHERE staff_id = :id";

    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $faculty_id);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row['total'];
}
function get_all_pending_requests_for_faculty($staff_id){
  $sql = "SELECT l.lor_request_id,s.f_name,s.l_name, s.stud_id, l.faculty_status, l.allocated_at
  FROM lor_allocation_master l JOIN lor_requests_master lr   ON lr.lor_id = l.lor_request_id JOIN 
  student_requests s ON s.stud_id = lr.stud_id WHERE l.staff_id = :id and l.faculty_status = 'Pending' ORDER BY l.allocated_at ASC";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $staff_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function get_all_approved_requests_for_faculty($staff_id){
     $sql = "SELECT l.lor_request_id,s.f_name,s.l_name, s.stud_id, l.faculty_status, l.allocated_at
  FROM lor_allocation_master l JOIN lor_requests_master lr   ON lr.lor_id = l.lor_request_id JOIN 
  student_requests s ON s.stud_id = lr.stud_id WHERE l.staff_id = :id and l.faculty_status = 'Approved' ORDER BY l.allocated_at ASC";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $staff_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}
function get_all_rejected_requests_for_faculty($staff_id){
      $sql = "SELECT l.lor_request_id,s.f_name,s.l_name, s.stud_id, l.faculty_status, l.allocated_at
  FROM lor_allocation_master l JOIN lor_requests_master lr   ON lr.lor_id = l.lor_request_id JOIN 
  student_requests s ON s.stud_id = lr.stud_id WHERE l.staff_id = :id and l.faculty_status = 'Rejected' ORDER BY l.allocated_at ASC";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $staff_id);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function save_lor($lor_id, $path){
    $sql = "INSERT INTO lor_generated_master
            (lor_request_id, file_path)
            VALUES (:id, :path)";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->bindParam(":path", $path);

    return $stmt->execute();
}
function get_lor($lor_id){
    $sql = "SELECT  * from lor_generated_master where lor_request_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function get_lor_details($lor_id){

    $sql = "SELECT
                lr.lor_id,
                lr.stud_id,
                s.f_name,
                s.l_name ,
                s.email
            FROM lor_requests_master lr
            JOIN student_requests s
            ON lr.stud_id = s.stud_id
            WHERE lr.lor_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function get_fac_details($staff_id){
  $sql = "SELECT emp_title , l_name , f_name , department_name from staff_master s join department_master d on s.department_id = d.department_id where s.staff_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $staff_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function get_generated_lor($lor_id){
    $sql = "SELECT file_path
            FROM lor_generated_master
            WHERE lor_request_id = :id";

    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id", $lor_id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function send_email($to, $subject, $message) {
     if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    } 
    else{
        require __DIR__ . '/../PHPMailer/src/PHPMailer.php';
        require __DIR__ . '/../PHPMailer/src/SMTP.php';
        require __DIR__ . '/../PHPMailer/src/Exception.php';
    }
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username = "MAIL_USER";
        $mail->Password = "MAIL_PASS";
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->setFrom('noreply@lorportal.com', 'LOR Portal');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Mail Error: " . $mail->ErrorInfo;
        return false;
    }
}
 function get_student_by_request($request_id) {
    $sql = "SELECT * FROM student_requests WHERE request_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id" , $request_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function get_student_by_lor_id($lor_id) {
    $sql = "SELECT sr.* FROM student_requests sr 
            JOIN lor_requests_master lr ON sr.stud_id = lr.stud_id 
            WHERE lr.lor_id = ?";
    $stmt = $this->con->prepare($sql);
    $stmt->execute([$lor_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
 function get_faculty_for_email($fac_id){
    $sql = "SELECT * from staff_master where staff_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id" ,$fac_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function get_course_name($course_id){
    $sql = "SELECT course_name from course_master where course_id = :id";
      $stmt = $this->con->prepare($sql);
    $stmt->bindParam(":id" ,$course_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['course_name'] ?? null;
}
function archive_lor($lor_id) {
$sql = "SELECT lr.lor_id,
               lr.stud_id,
               lr.status,
               s.f_name,
               s.l_name,
               sm.emp_id,
               la.faculty_status
        FROM lor_requests_master lr
        JOIN student_requests s
             ON lr.stud_id = s.stud_id
        LEFT JOIN lor_allocation_master la
             ON lr.lor_id = la.lor_request_id
        LEFT JOIN staff_master sm
             ON la.staff_id = sm.staff_id
        WHERE lr.lor_id = :id";
          $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':id',$lor_id);
    $stmt->execute();

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$data){
        return false;
    }

    $student_name = $data['f_name']." ".$data['l_name'];

    $insert = "INSERT INTO lor_past_records
              (lor_id,stud_id,student_name,fac_id,
               admin_status,faculty_status,archive_reason)
               VALUES
              (:lor_id,:stud_id,:student_name,:fac_id,
               :admin_status,:faculty_status,:reason)";

    $stmt = $this->con->prepare($insert);

    $stmt->execute([
        ':lor_id' => $data['lor_id'],
        ':stud_id' => $data['stud_id'],
        ':student_name' => $student_name,
        ':fac_id' => $data['emp_id'],
        ':admin_status' => $data['status'],
        ':faculty_status' => $data['faculty_status'],
        ':reason' => 'Archived'
    ]);
    $this->con->prepare("DELETE FROM lor_allocation_master WHERE lor_request_id=?")
              ->execute([$lor_id]);

    $this->con->prepare("DELETE FROM faculty_request_master WHERE lor_id=?")
              ->execute([$lor_id]);

    $this->con->prepare("DELETE FROM semester_data_master WHERE lor_id=?")
              ->execute([$lor_id]);

    $this->con->prepare("DELETE FROM exam_details_master WHERE lor_id=?")
              ->execute([$lor_id]);

    $this->con->prepare("DELETE FROM university_details_master WHERE lor_id=?")
              ->execute([$lor_id]);
    $this->con->prepare("DELETE FROM lor_requests_master WHERE lor_id=?")
              ->execute([$lor_id]);

    return true;}

    function search_lor_by_student_id($stud_id){

    $sql = "SELECT lr.*,
                   sr.f_name,
                   sr.l_name
            FROM lor_requests_master lr
            JOIN student_requests sr
                ON lr.stud_id = sr.stud_id
            WHERE lr.stud_id LIKE :stud_id
            ORDER BY lr.lor_id DESC";

    $stmt = $this->con->prepare($sql);

    $search = "%".$stud_id."%";

    $stmt->bindParam(':stud_id', $search);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function get_all_past_records(){

    $sql = "SELECT *
            FROM lor_past_records
            ORDER BY archive_date DESC";

    $stmt = $this->con->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function search_past_records($stud_id){

    $sql = "SELECT *
            FROM lor_past_records
            WHERE stud_id LIKE :stud_id
            ORDER BY archive_date DESC";

    $stmt = $this->con->prepare($sql);

    $search = "%".$stud_id."%";

    $stmt->bindParam(':stud_id',$search);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function can_apply_again($stud_id){

    $sql = "SELECT lr.status, la.faculty_status
            FROM lor_requests_master lr
            LEFT JOIN lor_allocation_master la
            ON lr.lor_id = la.lor_request_id
            WHERE lr.stud_id = :id
            ORDER BY lr.lor_id DESC
            LIMIT 1";

    $stmt = $this->con->prepare($sql);
    $stmt->execute([':id'=>$stud_id]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$row){
        return true;
    }
    if($row['status'] == "pending" || $row['faculty_status'] == "Pending"){
        return false;
    }
    return true;
}
 function reapply_lor($stud_id)
{
    $sql = "SELECT lor_id 
            FROM lor_requests_master
            WHERE stud_id = :stud_id
            ORDER BY lor_id DESC
            LIMIT 1";

    $stmt = $this->con->prepare($sql);
    $stmt->execute([':stud_id' => $stud_id]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$row){
        return true;
    }

    $lor_id = $row['lor_id'];
    return $this->archive_lor($lor_id);
}
 function search_signin_by_student($stud_id)
{
    $sql = "SELECT *
            FROM student_requests
            WHERE stud_id LIKE :stud_id";

    $stmt = $this->con->prepare($sql);

    $stmt->execute([
        ':stud_id' => "%$stud_id%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 function search_lor_by_student($stud_id)
{
    $sql = "SELECT *
            FROM lor_requests_master
            WHERE stud_id LIKE :stud_id";

    $stmt = $this->con->prepare($sql);

    $stmt->execute([
        ':stud_id' => "%$stud_id%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
  function search_staff_records($fac_id){
    $sql = "SELECT s.*,d.department_name
            FROM staff_master s
            LEFT JOIN department_master d
            ON s.department_id = d.department_id
             where s.emp_id like :id  ORDER BY s.department_id ASC";
     $stmt = $this->con->prepare($sql);

    $stmt->execute([
        ':id' => "%$fac_id%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
 function get_fac_name($faculty_id)
{
    $sql = "SELECT faculty_name 
            FROM faculty_master 
            WHERE faculty_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':id', $faculty_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['faculty_name'] ?? '';
}
 function get_ins_name($institute_id)
{
    $sql = "SELECT institute_name 
            FROM institute_master 
            WHERE institute_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':id', $institute_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['institute_name'] ?? '';
}
function get_dept_name($department_id)
{
    $sql = "SELECT department_name 
            FROM department_master 
            WHERE department_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':id', $department_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['department_name'] ?? '';
}
function get_cou_name($course_id)
{
    $sql = "SELECT course_name 
            FROM course_master 
            WHERE course_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':id', $course_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['course_name'] ?? '';
}
function changepassword($password,$stud_id)
{
    $sql = "UPDATE student_requests
            SET pwd = :pwd
            WHERE stud_id = :id";

    $stmt = $this->con->prepare($sql);

    $stmt->bindParam(':pwd',$password);
    $stmt->bindParam(':id',$stud_id);

    return $stmt->execute();
}
function update_student_contact($stud_id,$email,$c_no)
{
    $sql = "UPDATE student_requests
            SET email = :email,
                c_no = :cno
            WHERE stud_id = :id";

    $stmt = $this->con->prepare($sql);

    $stmt->bindParam(':email',$email);
    $stmt->bindParam(':cno',$c_no);
    $stmt->bindParam(':id',$stud_id);

    return $stmt->execute();
}
function get_admin(){
    $sql = "Select * from admin_master";
    $stmt = $this->con->prepare($sql);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
 function change_admin_password($hashedPassword, $admin_id)
{
    $sql = "UPDATE admin_master
            SET password = :pwd
            WHERE admin_id = :id";

    $stmt = $this->con->prepare($sql);

    $stmt->bindParam(':pwd', $hashedPassword);
    $stmt->bindParam(':id', $admin_id);

    return $stmt->execute();
}
function get_faculty($faculty_id){
    $sql = "SELECT * from staff_master where staff_id = :id";
    $stmt = $this->con->prepare($sql);
    $stmt->bindParam(':id', $faculty_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public function change_fac_pass($hashedPassword, $faculty_id)
{
    $sql = "UPDATE staff_master
            SET password = :pwd
            WHERE staff_id = :id";

    $stmt = $this->con->prepare($sql);

    $stmt->bindParam(':pwd', $hashedPassword);
    $stmt->bindParam(':id', $faculty_id);

    return $stmt->execute();
}
function update_fac_contact($faculty_id,$email,$c_no){
     $sql = "UPDATE staff_master
            SET email_id = :email,
                c_no = :cno
            WHERE staff_id = :id";

    $stmt = $this->con->prepare($sql);

    $stmt->bindParam(':email',$email);
    $stmt->bindParam(':cno',$c_no);
    $stmt->bindParam(':id',$staff_id);

    return $stmt->execute();
}
 };
?>
