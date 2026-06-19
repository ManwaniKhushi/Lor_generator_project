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
  })};
const facultyDiv = document.getElementById("facultyDropdowns");
const addFacultyBtn = document.getElementById("addFacultyBtn");
const maxFaculty = 3;
let facultyOptionsHtml = "";

function fetchFacultyOptions() {
  if (!STUDENT_DEPARTMENT_ID) return;
  
  fetch(`../Admin/fetch_faculty.php?department_id=${STUDENT_DEPARTMENT_ID}`)
    .then(res => res.text())
    .then(data => {
      facultyOptionsHtml = data;
      document.querySelectorAll(".facultyDropdown").forEach(d => {
        d.innerHTML = data;
      });
    });
}

function createFacultyDropdown() {
  const wrapper = document.createElement("div");
  wrapper.className = "faculty-wrapper";
  wrapper.innerHTML = `
    <select name="faculty_ids[]" class="facultyDropdown" required>
      ${facultyOptionsHtml}
    </select>
    <button type="button" class="removeFaculty">✖</button>`;
  facultyDiv.appendChild(wrapper);
  updateAddButtonState();
}

addFacultyBtn.addEventListener("click", () => {
  if (document.querySelectorAll(".facultyDropdown").length < maxFaculty) {
    createFacultyDropdown();
  }
});

facultyDiv.addEventListener("click", (e) => {
  if (e.target.classList.contains("removeFaculty")) {
    e.target.parentElement.remove();
    updateAddButtonState();
  }
});

facultyDiv.addEventListener("change", updateFacultyLogic);

function updateFacultyLogic() {
  const dropdowns = document.querySelectorAll(".facultyDropdown");
  const selectedValues = Array.from(dropdowns).map(d => d.value).filter(v => v);
  dropdowns.forEach(dropdown => {
    Array.from(dropdown.options).forEach(opt => {
      if (!opt.value) return;
      opt.disabled = selectedValues.includes(opt.value) && dropdown.value !== opt.value;
    });
  });
}

function updateAddButtonState() {
  addFacultyBtn.disabled = document.querySelectorAll(".facultyDropdown").length >= maxFaculty;
}

fetchFacultyOptions();

const semBody = document.getElementById("semesterTableBody");
const addSemBtn = document.getElementById("addSemesterRowBtn");
let semIndex = 0;

function createSemRow(i, showRemoveBtn = false) {
  return `<tr>
    <td><input type="number" name="semesters[${i}][number]" value="${i+1}" readonly style="width:60px"></td>
    <td><input type="text" class="attendance-input" name="semesters[${i}][attendance]" required placeholder="Attendance" style="width:120px"></td>
    <td><input type="text" class="cgpa-input" name="semesters[${i}][cgpa]" required placeholder="CGPA" style="width:80px"></td>
    <td>${showRemoveBtn ? '<button type="button" class="removeSemesterRowBtn">Remove</button>' : ''}</td>
  </tr>`;
}

addSemBtn.addEventListener("click", () => {
  if (semBody.children.length < 8) {
    semBody.insertAdjacentHTML("beforeend", createSemRow(semIndex++, true));
  }
});

semBody.addEventListener("click", e => {
  if (e.target.classList.contains("removeSemesterRowBtn")) {
    if (semBody.children.length > 4) e.target.closest("tr").remove();
  }
});

for (let i = 0; i < 4; i++) {
  semBody.insertAdjacentHTML("beforeend", createSemRow(semIndex++, false));
}
const uniContainer = document.getElementById("universitiesContainer");
const addUniBtn = document.getElementById("addUniversityBtn");
let uniIndex = 0;

function createUni(i) {
  return `<div class="university-form" style="border:1px solid #6c9; padding:15px; margin-bottom:10px; position:relative;">
    <button type="button" class="removeUniversityBtn" style="position:absolute; top:5px; right:5px;">&times;</button>
    <div class="form-row">
      <div class="form-group">
        <label>University Name:</label>
        <input type="text" name="universities[${i}][name]" required>
      </div>
      <div class="form-group">
        <label>Course:</label>
        <input type="text" name="universities[${i}][course]" required>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Country:</label>
        <input type="text" name="universities[${i}][country]" required>
      </div>
      <div class="form-group">
        <label>Intake:</label>
        <input type="text" name="universities[${i}][intake]" required>
      </div>
    </div>
  </div>`;
}

addUniBtn.addEventListener("click", () => {
  if (uniContainer.children.length < 4) uniContainer.insertAdjacentHTML("beforeend", createUni(uniIndex++));
});

uniContainer.addEventListener("click", e => {
  if (e.target.classList.contains("removeUniversityBtn")) {
    e.target.parentElement.remove();
  }
});

uniContainer.insertAdjacentHTML("beforeend", createUni(uniIndex++));

const examContainer = document.getElementById("examsContainer");
const addExamBtn = document.getElementById("addExamBtn");
let examIdx = 0;

function createExam(i) {
  return `<div class="exam-form" style="border:1px solid #99c; padding:15px; margin-bottom:10px; position:relative;">
    <button type="button" class="removeExamBtn" style="position:absolute; top:5px; right:5px;">&times;</button>
    <div class="form-row">
      <div class="form-group">
        <label>Exam Name:</label>
        <input type="text" name="exams[${i}][name]" required>
      </div>
      <div class="form-group">
        <label>Score:</label>
        <input type="number" step="0.01" name="exams[${i}][score]" required>
      </div>
    </div>
  </div>`;
}

addExamBtn.addEventListener("click", () => {
  if (examContainer.children.length < 5) examContainer.insertAdjacentHTML("beforeend", createExam(examIdx++));
});

examContainer.addEventListener("click", e => {
  if (e.target.classList.contains("removeExamBtn")) {
    e.target.parentElement.remove();
  }
});

examContainer.insertAdjacentHTML("beforeend", createExam(examIdx++));

document.addEventListener("input", function(e) {
  if (e.target.classList.contains("attendance-input") || e.target.classList.contains("cgpa-input")) {
    let val = e.target.value.replace(/[^\d.]/g, '');
    if (parseFloat(val) > (e.target.classList.contains("attendance-input") ? 100 : 10)) {
      val = e.target.classList.contains("attendance-input") ? "100" : "10";
    }
    e.target.value = val;
  }
});