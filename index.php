<!DOCTYPE html>
<html>
<head>
  <title>Student Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

  <h2>Student Management System</h2>

  <!-- Toggle Button -->
  <button id="toggleBtn" onclick="toggleSections()">Show Student List</button>

  <!-- Registration Section -->
  <div id="registrationSection">
    <form id="studentForm">
      <input id="name" name="name" placeholder="Student Name">
      <input id="sid" name="id" placeholder="Student ID">
      <div class="form-group">
        <label for="birth">Birth Date</label>
        <input id="birth" name="birth" type="date" placeholder="Select birth date">
      </div>
      <select id="gender" name="gender">
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
      </select>
      <input id="email" name="email" type="email" placeholder="Email">
      <input id="contact" name="contact" placeholder="Contact Number">

      <button type="button" onclick="saveStudent()">Add Student</button>
      <button type="button" id="updateBtn" onclick="updateStudent()" style="display:none;">Update Student</button>
    </form>
  </div>

  <!-- Student List Section -->
  <div id="listSection" style="display:none; margin-top:20px;">
    <h3>Student List</h3>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>ID</th>
          <th>DOB</th>
          <th>Gender</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="studentTable"></tbody>
    </table>
  </div>

</div>

<script>
let selectedId = null;
let showingList = false;

// Toggle sections
function toggleSections() {
  showingList = !showingList;
  document.getElementById("registrationSection").style.display = showingList ? "none" : "block";
  document.getElementById("listSection").style.display = showingList ? "block" : "none";
  document.getElementById("toggleBtn").innerText = showingList ? "Show Registration Form" : "Show Student List";
}

// Enable/disable edit mode
function setEditMode(isEditing) {
    document.getElementById("sid").disabled = isEditing;
    document.getElementById("updateBtn").style.display = isEditing ? "inline" : "none";
    document.querySelector("#studentForm button[onclick='saveStudent()']").disabled = isEditing;
}

// Load students
function loadStudents() {
  fetch("students.json")
    .then(res => res.json())
    .then(data => {
      let table = document.getElementById("studentTable");
      table.innerHTML = "";
      data.forEach(s => {
        table.innerHTML += `
          <tr>
            <td>${s.name}</td>
            <td>${s.id}</td>
            <td>${s.birth}</td>
            <td>${s.gender}</td>
            <td>${s.email}</td>
            <td>${s.contact}</td>
            <td>
              <button onclick="editStudent('${s.id}')">Edit</button>
              <button onclick="deleteStudent('${s.id}')">Delete</button>
            </td>
          </tr>
        `;
      });
    });
}

// Save student
function saveStudent() {
  if(selectedId) { alert("Currently editing a student. Click Update instead."); return; }

  const name = document.getElementById("name").value;
  const id = document.getElementById("sid").value;
  if(!name || !id) { alert("Name and ID are required"); return; }

  let formData = new FormData();
  formData.append("action","add");
  formData.append("name", name);
  formData.append("id", id);
  formData.append("birth", document.getElementById("birth").value);
  formData.append("gender", document.getElementById("gender").value);
  formData.append("email", document.getElementById("email").value);
  formData.append("contact", document.getElementById("contact").value);

  fetch("api.php",{ method:"POST", body: formData })
    .then(res=>res.json())
    .then(data=>{
      alert(data.msg);
      if(data.status==="success"){
        document.getElementById("studentForm").reset();
        loadStudents();
        if(!showingList) toggleSections();
      }
    });
}

// Edit student
function editStudent(id) {
  fetch("students.json")
    .then(res=>res.json())
    .then(data=>{
      const student = data.find(s=>s.id===id);
      if(student){
        selectedId = id;
        document.getElementById("name").value = student.name;
        document.getElementById("sid").value = student.id;
        document.getElementById("birth").value = student.birth;
        document.getElementById("gender").value = student.gender;
        document.getElementById("email").value = student.email;
        document.getElementById("contact").value = student.contact;

        setEditMode(true);
        if(showingList) toggleSections();
      }
    });
}

// Update student
function updateStudent() {
  if(!selectedId) return;

  let formData = new FormData();
  formData.append("action","update");
  formData.append("id", selectedId);
  formData.append("name", document.getElementById("name").value);
  formData.append("birth", document.getElementById("birth").value);
  formData.append("gender", document.getElementById("gender").value);
  formData.append("email", document.getElementById("email").value);
  formData.append("contact", document.getElementById("contact").value);

  fetch("api.php",{ method:"POST", body: formData })
    .then(res=>res.json())
    .then(data=>{
      alert(data.msg);
      if(data.status==="success"){
        document.getElementById("studentForm").reset();
        setEditMode(false);
        selectedId = null;
        loadStudents();
        if(!showingList) toggleSections();
      }
    });
}

// Delete student
function deleteStudent(id){
  if(!confirm("Are you sure you want to delete this student?")) return;

  let formData = new FormData();
  formData.append("action","delete");
  formData.append("id", id);

  fetch("api.php",{ method:"POST", body: formData })
    .then(res=>res.json())
    .then(data=>{
      alert(data.msg);
      loadStudents();
    });
}

loadStudents();
</script>
</body>
</html>
