console.log("JS Loaded");

document.addEventListener("DOMContentLoaded", function () {

  // 🌙 DARK MODE
  const themeBtn = document.getElementById("themeBtn");
  if (themeBtn) {
    themeBtn.addEventListener("click", function () {
      document.body.classList.toggle("dark");
    });
  }

  // 📂 DROPDOWN MENU
  const dropdownBtns = document.querySelectorAll(".dropdown-btn");
  dropdownBtns.forEach(button => {
    button.addEventListener("click", function () {
      const menu = button.querySelector(".dropdown-menu");
      if (menu) {
        menu.classList.toggle("open");
        button.classList.toggle("active");
      }
    });
  });

  // 🎓 FORM DROPDOWNS
  const facultyEl = document.getElementById("faculty");
  const instituteEl = document.getElementById("institute");
  const departmentEl = document.getElementById("department");
  const courseEl = document.getElementById("course");

  if (!facultyEl || !instituteEl || !departmentEl || !courseEl) return;

  // Disable institute, department, course initially
  instituteEl.disabled = !facultyEl.value;
  departmentEl.disabled = true;
  courseEl.disabled = true;

  // FACULTY → INSTITUTE
  facultyEl.addEventListener("change", function () {
    const faculty_id = this.value;
    instituteEl.innerHTML = "<option>Choose Institute</option>";
    departmentEl.innerHTML = "<option>Choose Department</option>";
    departmentEl.disabled = true;

    if (!faculty_id) {
      instituteEl.disabled = true;
      return;
    }

    instituteEl.disabled = false;
    instituteEl.innerHTML = "<option>Loading...</option>";

    fetch("Admin/fetch_institutes.php?faculty_id=" + faculty_id)
      .then(res => res.text())
      .then(data => {
        instituteEl.innerHTML = data;
        departmentEl.innerHTML = "<option>Choose Department</option>";
        departmentEl.disabled = true;
      })
      .catch(err => console.error("Institute Fetch Error:", err));
  });

  // INSTITUTE → DEPARTMENT
  instituteEl.addEventListener("change", function () {
    const institute_id = this.value;
    departmentEl.innerHTML = "<option>Choose Department</option>";

    if (!institute_id) {
      departmentEl.disabled = true;
      return;
    }

    departmentEl.disabled = false;
    departmentEl.innerHTML = "<option>Loading...</option>";

    fetch("Admin/fetch_departments.php?institute_id=" + institute_id)
      .then(res => res.text())
      .then(data => {
        departmentEl.innerHTML = data;
      })
      .catch(err => console.error("Department Fetch Error:", err));
  });

  // DEPARTMENT → COURSE
  departmentEl.addEventListener("change", function () {
    const department_id = this.value;
    courseEl.innerHTML = "<option value=''>Choose Course</option>";

    if (!department_id) {
      courseEl.disabled = true;
      return;
    }

    courseEl.disabled = false;
    courseEl.innerHTML = "<option>Loading...</option>";

    fetch("Admin/fetch_courses.php?department_id=" + department_id)
      .then(res => res.text())
      .then(data => {
        courseEl.innerHTML = data;
      })
      .catch(err => console.error("Course Fetch Error:", err));
  });
  if(otpSent === "yes"){

  if(oldFaculty){
    facultyEl.value = oldFaculty;

    fetch("Admin/fetch_institutes.php?faculty_id=" + oldFaculty)
    .then(res => res.text())
    .then(data => {

      instituteEl.innerHTML = data;
      instituteEl.value = oldInstitute;

      return fetch("Admin/fetch_departments.php?institute_id=" + oldInstitute);

    })
    .then(res => res.text())
    .then(data => {

      departmentEl.innerHTML = data;
      departmentEl.value = oldDepartment;

      return fetch("Admin/fetch_courses.php?department_id=" + oldDepartment);

    })
    .then(res => res.text())
    .then(data => {

      courseEl.innerHTML = data;
      courseEl.value = oldCourse;

    });
  }

}
if(otpSent === "yes"){

  if(oldFaculty){
    facultyEl.value = oldFaculty;

    fetch("Admin/fetch_institutes.php?faculty_id=" + oldFaculty)
    .then(res => res.text())
    .then(data => {

      instituteEl.innerHTML = data;
      instituteEl.value = oldInstitute;

      return fetch("Admin/fetch_departments.php?institute_id=" + oldInstitute);

    })
    .then(res => res.text())
    .then(data => {

      departmentEl.innerHTML = data;
      departmentEl.value = oldDepartment;

      return fetch("Admin/fetch_courses.php?department_id=" + oldDepartment);

    })
    .then(res => res.text())
    .then(data => {

      courseEl.innerHTML = data;
      courseEl.value = oldCourse;

    });
  }

}


  // 🔢 Contact input: only numbers
  const cnoEl = document.getElementById("c_no");
  if (cnoEl) {
    cnoEl.addEventListener("input", function () {
      this.value = this.value.replace(/[^0-9]/g, "");
    });
  }

  // 📧 Email validation
  const emailEl = document.getElementById("email_id");
  if (emailEl) {
    emailEl.addEventListener("blur", function () {
      const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!pattern.test(this.value)) {
        alert("Please enter a valid email address");
      }
    });
  }

  // 🔒 Student ID → password autofill
  const studIDEl = document.getElementById("stud_id");
  const pwdEl = document.getElementById("pwd");
  if (studIDEl && pwdEl) {
    studIDEl.addEventListener("input", function () {
      pwdEl.value = studIDEl.value;
    });
  }

  // 📝 Old form values & OTP state from PHP
  const otpSent = "<?php echo $otp_sent ? 'yes' : 'no'; ?>";
  const oldFaculty = "<?php echo old('faculty_id'); ?>";
  const oldInstitute = "<?php echo old('institute_id'); ?>";
  const oldDepartment = "<?php echo old('department_id'); ?>";
  const oldCourse = "<?php echo old('course_id'); ?>";

  const signupForm = document.getElementById("signupForm");

  // Async function to fetch and set dropdowns, then disable
  async function fetchAndSet(url, selectEl, value) {
    try {
      const res = await fetch(url);
      const data = await res.text();
      selectEl.innerHTML = data;
      if (value) {
        const optionExists = Array.from(selectEl.options).some(opt => opt.value === value);
        if (optionExists) selectEl.value = value;
      }
      selectEl.disabled = true;
    } catch (err) {
      console.error("Fetch Error:", err);
    }
  }

  // 🌟 Restore old values & disable form after OTP sent
  if (otpSent === "yes" && signupForm) {
    // Disable all signup inputs except OTP & Verify
    const inputs = signupForm.querySelectorAll("input, select, button, textarea");
    inputs.forEach(el => {
      if (!["otp", "verify"].includes(el.name)) el.disabled = true;
    });

    // Restore dropdown values dynamically
    if (facultyEl && oldFaculty) {
      (async function () {
        facultyEl.value = oldFaculty;
        facultyEl.disabled = true;

        if (instituteEl && oldInstitute) {
          await fetchAndSet("Admin/fetch_institutes.php?faculty_id=" + oldFaculty, instituteEl, oldInstitute);
        }

        if (departmentEl && oldDepartment) {
          await fetchAndSet("Admin/fetch_departments.php?institute_id=" + oldInstitute, departmentEl, oldDepartment);
        }

        if (courseEl && oldCourse) {
          await fetchAndSet("Admin/fetch_courses.php?department_id=" + oldDepartment, courseEl, oldCourse);
        }
      })();
    }
  }

  // 🔘 Optional: disable signup form after Sign Up clicked (if you want)
  const signupBtn = document.getElementById("signupBtn");
  if (signupBtn && signupForm) {
    signupBtn.addEventListener("click", function () {
      // Only disable after form submission to avoid blocking mail
      setTimeout(() => {
        const inputs = signupForm.querySelectorAll("input, select, button, textarea");
        inputs.forEach(el => {
          if (!["otp", "verify"].includes(el.name)) el.disabled = true;
        });
      }, 50); // small delay to allow form submit
    });
  }
// Restore dropdown values after OTP redirect
if(oldFaculty){

    facultyEl.value = oldFaculty;
    instituteEl.disabled = false;

    fetch("Admin/fetch_institutes.php?faculty_id=" + oldFaculty)
    .then(res => res.text())
    .then(data => {

        instituteEl.innerHTML = data;

        if(oldInstitute){
            instituteEl.value = oldInstitute;
            departmentEl.disabled = false;

            fetch("Admin/fetch_departments.php?institute_id=" + oldInstitute)
            .then(res => res.text())
            .then(data => {

                departmentEl.innerHTML = data;

                if(oldDepartment){
                    departmentEl.value = oldDepartment;
                    courseEl.disabled = false;

                    fetch("Admin/fetch_courses.php?department_id=" + oldDepartment)
                    .then(res => res.text())
                    .then(data => {

                        courseEl.innerHTML = data;

                        if(oldCourse){
                            courseEl.value = oldCourse;
                        }

                    });
                }

            });
        }

    });

}
});
const btn = document.getElementById("themeBtn");

// apply saved theme on page load
if (localStorage.getItem("theme") === "dark") {
  document.body.classList.add("dark");
}

btn.addEventListener("click", () => {
  document.body.classList.toggle("dark");

  if (document.body.classList.contains("dark")) {
    localStorage.setItem("theme", "dark");
  } else {
    localStorage.setItem("theme", "light");
  }
});