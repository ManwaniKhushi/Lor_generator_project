document.addEventListener("DOMContentLoaded", function () {
const themeBtn = document.getElementById("themeBtn");
if (localStorage.getItem("theme") === "dark") {
  document.body.classList.add("dark");
}

if (themeBtn) {
  themeBtn.addEventListener("click", function () {
    document.body.classList.toggle("dark");
    
    if (document.body.classList.contains("dark")) {
      localStorage.setItem("theme", "dark");
    } else {
      localStorage.setItem("theme", "light");
    }
  });
}
  const dropdownBtns = document.querySelectorAll(".dropdown-btn");
  dropdownBtns.forEach(function (button) {
    button.addEventListener("click", function () {
      const menu = button.querySelector(".dropdown-menu");
      if (menu) {
        menu.classList.toggle("open");
        button.classList.toggle("active");
      }
    });
  });

const faculty = document.getElementById("faculty");
const institute = document.getElementById("institute");
const department = document.getElementById("department");

if (!faculty || !institute) return;

if (!faculty.value) {
  institute.disabled = true;
} else {
  institute.disabled = false;
}

faculty.addEventListener("change", function () {

  const faculty_id = this.value;

  department.disabled = true;

  if (faculty === "") {
    institute.disabled = true;
    return;
  }

  institute.disabled = false;
  institute.innerHTML = "<option>Loading...</option>";

  fetch("fetch_institutes.php?faculty_id=" + faculty_id)
    .then(response => response.text())
    .then(data => {
      institute.innerHTML = data;

      department.innerHTML = "<option value=''>Choose Department</option>";
      department.disabled = true;
    })
    .catch(error => {
      console.error("Institute Fetch Error:", error);
    });
});


institute.addEventListener("change", function () {

  const institute_id = this.value;

  department.innerHTML = "<option value=''>Choose Department</option>";

  if (institute_id === "") {
    department.disabled = true;
    return;
  }

  department.disabled = false;
  department.innerHTML = "<option>Loading...</option>";

  fetch("fetch_departments.php?institute_id=" + institute_id)
    .then(response => response.text())
    .then(data => {
      department.innerHTML = data;
    })
    .catch(error => {
      console.error("Department Fetch Error:", error);
    });
});


const course = document.getElementById("course");

department.addEventListener("change" ,function(){
  const department_id = this.value;
  if(department_id === ""){
    course.disabled= true;
    return;
  }
  course.disabled = false;
 fetch("fetch_courses.php?department_id=" + department_id)
    .then(response => response.text())
    .then(data => {
      course.innerHTML = data;
    })
    .catch(error => {
      console.error("Course Fetch Error:", error);
    });

});
 const emp_title = document.getElementById("emp_title");
 const f_name = document.getElementById("f_name");
 const l_name = document.getElementById("l_name");

emp_title.addEventListener("change", function () {

  const emp_title= this.value;

  f_name.innerHTML = "Choose Employee Title";
  l_name.innerHTML = "Choose Employee Title";

  l_name.disabled = true;

  if (emp_title === "") {
    f_name.disabled = true;
    return;
  }

  f_name.disabled = false;
  l_name.disabled = false;
    });

 
 document.getElementById("c_no").addEventListener("input" , function(){
 this.value = this.value.replace(/[^0-9]/g,"");
 });

  document.getElementById("emp_id").addEventListener("input" , function(){
 this.value = this.value.replace(/[^0-9]/g,"");
 });
  document.getElementById("email_id").addEventListener("blur" , function(){
  let email = this.value;
  let pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if(!pattern.test(email)){
    alert("Please enter a valid email address");
  }
  });

    const empId = document.getElementById("emp_id");
    const username = document.getElementById("username");
    const password = document.getElementById("pwd");

    empId.addEventListener("input", function () {
        username.value = empId.value;
        password.value = empId.value;
    });
     document.getElementById("lorSearch").addEventListener("keyup", function () {

    let query = this.value;

    if (query.length === 0) {
        document.getElementById("resultBox").innerHTML = "";
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("GET", "search_lor_ajax.php?q=" + query, true);

    xhr.onload = function () {
        if (this.status == 200) {
            document.getElementById("resultBox").innerHTML = this.responseText;
        }
    }});
});

 