<?php
session_start();
include("db_connect.php");

// ✅ Redirect if not logged in
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

// ✅ ADD STUDENT
if (isset($_POST['add_student'])) {
  $student_id = $_POST['student_id'];
  $first_name = $_POST['first_name'];
  $middle_initial = $_POST['middle_initial'];
  $last_name = $_POST['last_name'];
  $course_year = $_POST['course_year'];
  $birthdate = $_POST['birthdate'];
  $contact = $_POST['contact'];
  $medical_history = $_POST['medical_history'];

  $sql = "INSERT INTO students (student_id, first_name, middle_initial, last_name, course_year, birthdate, contact, medical_history)
          VALUES ('$student_id', '$first_name', '$middle_initial', '$last_name', '$course_year', '$birthdate', '$contact', '$medical_history')";
  mysqli_query($conn, $sql);
}

// ✅ UPDATE STUDENT
if (isset($_POST['update_student'])) {
  $id = $_POST['student_id_hidden'];
  $student_id = $_POST['student_id'];
  $first_name = $_POST['first_name'];
  $middle_initial = $_POST['middle_initial'];
  $last_name = $_POST['last_name'];
  $course_year = $_POST['course_year'];
  $birthdate = $_POST['birthdate'];
  $contact = $_POST['contact'];
  $medical_history = $_POST['medical_history'];

  $sql = "UPDATE students SET student_id='$student_id', first_name='$first_name', middle_initial='$middle_initial',
          last_name='$last_name', course_year='$course_year', birthdate='$birthdate', contact='$contact',
          medical_history='$medical_history' WHERE id=$id";
  mysqli_query($conn, $sql);
}

// ✅ DELETE STUDENT
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  mysqli_query($conn, "DELETE FROM students WHERE id=$id");
  header("Location: students.php");
  exit();
}

// ✅ FETCH ALL STUDENTS
$search = $_GET['search'] ?? '';
$query = "SELECT * FROM tbl_students WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR student_id LIKE '%$search%' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Students - SchoolClinicPro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 h-screen flex flex-col">

  <!-- ✅ HEADER -->
  <header class="fixed top-0 left-0 right-0 h-16 bg-white shadow-md flex items-center justify-between px-4 lg:px-6 z-50">
    <div class="flex items-center gap-2">
      <button id="menu-btn" class="lg:hidden flex flex-col justify-center items-center w-10 h-10 mr-2 z-50">
        <span class="block w-6 h-0.5 bg-gray-800 rounded"></span>
        <span class="block w-6 h-0.5 bg-gray-800 rounded my-1"></span>
        <span class="block w-6 h-0.5 bg-gray-800 rounded"></span>
      </button>

      <img src="logo.png" alt="Logo" class="h-8 w-8">
      <span class="text-lg font-bold text-green-700">SchoolClinicPro</span>
    </div>

    <div class="flex items-center gap-3">
      <img src="admin.jpg" alt="Admin" class="h-10 w-10 rounded-full border border-gray-300">
      <span class="text-gray-700 font-medium"><?= $_SESSION['username'] ?></span>
    </div>
  </header>

  <!-- ✅ SIDEBAR (Old Style like Clinic Records) -->
  <aside id="sidebar" class="fixed top-16 left-0 w-64 bg-green-700 text-white flex flex-col shadow-lg h-[calc(100%-4rem)] overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-300 z-40">
    <div class="p-6 text-2xl font-bold border-b border-green-600 text-center">
      🏫 SchoolClinicPro
    </div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="dashboard.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">📊 Dashboard</a>
      <a href="clinicrecords.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">🏥 Clinic Records</a>
      <a href="students.php" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 font-semibold shadow-sm">🎓 Students</a>
      <a href="faculty.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">👨‍🏫 Faculty</a>
      <a href="#" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">⚙️ Settings</a>
    </nav>
    <a href="logout.php" 
       class="block px-4 py-2 m-4 rounded-lg bg-red-500 hover:bg-red-600 text-center font-semibold shadow-md">
      Logout
    </a>
  </aside>

  <!-- ✅ MAIN CONTENT -->
  <main class="flex-1 ml-0 lg:ml-64 pt-20 px-4 lg:px-6 overflow-y-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-green-700">Student Records</h1>

      <form method="GET" class="flex space-x-2">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
          placeholder="Search student..."
          class="px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
        <button type="submit"
          class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">Search</button>
      </form>

      <button onclick="openAddModal()"
        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">➕ Add Student</button>
    </div>

    <!-- ✅ TABLE -->
    <div class="bg-white p-4 rounded-lg shadow">
      <table class="w-full text-left">
        <thead>
          <tr class="bg-green-100">
            <th class="py-2 px-3">Student ID</th>
            <th class="py-2 px-3">Name</th>
            <th class="py-2 px-3">Course & Year</th>
            <th class="py-2 px-3">Contact</th>
            <th class="py-2 px-3">Medical History</th>
            <th class="py-2 px-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr class="border-b hover:bg-gray-50">
            <td class="py-2 px-3"><?= $row['student_id'] ?></td>
            <td class="py-2 px-3"><?= $row['first_name'] ?> <?= $row['middle_initial'] ?> <?= $row['last_name'] ?></td>
            <td class="py-2 px-3"><?= $row['course_year'] ?></td>
            <td class="py-2 px-3"><?= $row['contact'] ?></td>
            <td class="py-2 px-3"><?= $row['medical_history'] ?></td>
            <td class="py-2 px-3">
              <button onclick='openEditModal(<?= json_encode($row) ?>)' class="text-blue-600 hover:underline mr-2">Edit</button>
              <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')" class="text-red-600 hover:underline">Delete</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- ✅ MODAL WITH MEDICAL HISTORY -->
  <div id="studentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
    <div class="bg-white w-96 p-6 rounded-lg shadow-lg">
      <h2 id="modalTitle" class="text-xl font-bold text-green-700 mb-4">Add Student</h2>

      <form method="POST" class="space-y-3">
        <input type="hidden" name="student_id_hidden" id="studentId">

        <div>
          <label class="block text-sm font-medium">Student ID</label>
          <input type="text" name="student_id" id="student_id" required class="w-full border px-2 py-1 rounded">
        </div>

        <div class="grid grid-cols-3 gap-2">
          <div>
            <label class="block text-sm font-medium">First Name</label>
            <input type="text" name="first_name" id="first_name" required class="w-full border px-2 py-1 rounded">
          </div>
          <div>
            <label class="block text-sm font-medium">M.I.</label>
            <input type="text" name="middle_initial" id="middle_initial" maxlength="1" class="w-full border px-2 py-1 rounded">
          </div>
          <div>
            <label class="block text-sm font-medium">Last Name</label>
            <input type="text" name="last_name" id="last_name" required class="w-full border px-2 py-1 rounded">
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium">Course & Year</label>
          <input type="text" name="course_year" id="course_year" required class="w-full border px-2 py-1 rounded">
        </div>

        <div>
          <label class="block text-sm font-medium">Birthdate</label>
          <input type="date" name="birthdate" id="birthdate" required class="w-full border px-2 py-1 rounded">
        </div>

        <div>
          <label class="block text-sm font-medium">Contact</label>
          <input type="text" name="contact" id="contact" required class="w-full border px-2 py-1 rounded">
        </div>

        <!-- ✅ MEDICAL HISTORY CHECKBOXES -->
        <label class="block text-sm font-medium mb-1">Medical History</label>
        <div class="grid grid-cols-2 gap-2 text-sm mb-3">
          <label><input type="checkbox" value="Asthma" class="mr-1"> Asthma</label>
          <label><input type="checkbox" value="Allergy" class="mr-1"> Allergy</label>
          <label><input type="checkbox" value="Diabetes" class="mr-1"> Diabetes</label>
          <label><input type="checkbox" value="Heart Disease" class="mr-1"> Heart Disease</label>
          <label><input type="checkbox" value="Hypertension" class="mr-1"> Hypertension</label>
          <label><input type="checkbox" value="Epilepsy" class="mr-1"> Epilepsy</label>
          <label><input type="checkbox" value="Anemia" class="mr-1"> Anemia</label>
          <label><input type="checkbox" id="othersCheckbox" value="Others" class="mr-1"> Others</label>
        </div>

        <input type="text" id="othersInput" placeholder="Please specify..." class="w-full border px-2 py-1 rounded hidden mb-3">
        <input type="hidden" name="medical_history" id="medical_history">

        <div class="flex justify-end space-x-2">
          <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
          <button type="submit" name="add_student" id="modalButton"
            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Save</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ✅ SCRIPT -->
  <script>
  const sidebar = document.getElementById('sidebar');
  document.getElementById('menu-btn').addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
  });

  function openAddModal() {
    document.getElementById("studentModal").classList.remove("hidden");
    document.getElementById("modalTitle").innerText = "Add Student";
    document.getElementById("modalButton").name = "add_student";
    document.querySelector("form").reset();
    document.getElementById("othersInput").classList.add("hidden");
    document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
  }

  function closeModal() {
    document.getElementById("studentModal").classList.add("hidden");
  }

  document.getElementById("othersCheckbox").addEventListener("change", function() {
    const input = document.getElementById("othersInput");
    input.classList.toggle("hidden", !this.checked);
  });

  document.querySelector("form").addEventListener("submit", function() {
    const checked = Array.from(document.querySelectorAll('input[type="checkbox"]:checked')).map(cb => cb.value);
    const othersValue = document.getElementById("othersInput").value.trim();
    if (othersValue && checked.includes("Others")) {
      checked[checked.indexOf("Others")] = "Others: " + othersValue;
    }
    document.getElementById("medical_history").value = checked.join(", ");
  });

  function openEditModal(student) {
    document.getElementById("modalTitle").innerText = "Edit Student";
    document.getElementById("modalButton").name = "update_student";
    document.getElementById("studentModal").classList.remove("hidden");

    document.getElementById("studentId").value = student.id;
    document.getElementById("student_id").value = student.student_id;
    document.getElementById("first_name").value = student.first_name;
    document.getElementById("middle_initial").value = student.middle_initial;
    document.getElementById("last_name").value = student.last_name;
    document.getElementById("course_year").value = student.course_year;
    document.getElementById("birthdate").value = student.birthdate;
    document.getElementById("contact").value = student.contact;

    document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
    document.getElementById("othersInput").classList.add("hidden");

    const medHistory = student.medical_history ? student.medical_history.split(", ") : [];
    document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
      if (medHistory.some(m => m.startsWith(cb.value))) {
        cb.checked = true;
        if (cb.value === "Others") {
          document.getElementById("othersInput").classList.remove("hidden");
          const custom = medHistory.find(m => m.startsWith("Others"));
          document.getElementById("othersInput").value = custom ? custom.split(": ")[1] || "" : "";
        }
      }
    });

    document.getElementById("medical_history").value = student.medical_history;
  }
  </script>

</body>
</html>
