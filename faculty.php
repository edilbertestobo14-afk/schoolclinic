<?php
session_start();
include("db_connect.php");

// ✅ ADD FACULTY HANDLER
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_faculty'])) {
  $first_name = $_POST['first_name'];
  $middle_initial = $_POST['middle_initial'];
  $last_name = $_POST['last_name'];
  $department = $_POST['department'];
  $contact = $_POST['contact'];
  $email = $_POST['email'];
  $address = $_POST['address'];

  $insert = "INSERT INTO faculty (first_name, middle_initial, last_name, department, contact, email, address)
             VALUES ('$first_name', '$middle_initial', '$last_name', '$department', '$contact', '$email', '$address')";
  mysqli_query($conn, $insert);
  header("Location: faculty.php");
  exit();
}

// ✅ SEARCH FACULTY
$search = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
  $search = mysqli_real_escape_string($conn, $_GET['search']);
  $result = mysqli_query($conn, "SELECT * FROM faculty 
                                 WHERE first_name LIKE '%$search%' 
                                 OR last_name LIKE '%$search%' 
                                 OR department LIKE '%$search%'
                                 ORDER BY id DESC");
} else {
  $result = mysqli_query($conn, "SELECT * FROM faculty ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Faculty - SchoolClinicPro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex bg-green-50">

  <!-- ✅ OLD SIDEBAR (Same as Clinic Records) -->
  <aside class="fixed top-0 left-0 w-64 bg-green-700 text-white h-full flex flex-col shadow-lg">
    <div class="p-6 text-2xl font-bold border-b border-green-600 text-center">
      🏫 SchoolClinicPro
    </div>
    <nav class="flex-1 p-4 space-y-2">
      <a href="dashboard.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        📊 Dashboard
      </a>
      <a href="clinicrecords.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        🏥 Clinic Records
      </a>
      <a href="students.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        🎓 Students
      </a>
      <a href="faculty.php" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 font-semibold shadow-sm">
        👨‍🏫 Faculty
      </a>
      <a href="reports.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        📑 Reports
      </a>
      <a href="settings.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        ⚙️ Settings
      </a>
    </nav>
    <a href="logout.php" 
       class="block px-4 py-2 m-4 rounded-lg bg-red-500 hover:bg-red-600 text-center font-semibold shadow-md">
       Logout
    </a>
  </aside>

  <!-- ✅ MAIN CONTENT -->
  <main class="flex-1 p-8 overflow-y-auto ml-64">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-green-700">Faculty Records</h1>
      <div class="flex items-center gap-3">
        <form method="GET">
          <input type="text" name="search" placeholder="Search Faculty..."
                 class="px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none"
                 value="<?= htmlspecialchars($search) ?>">
        </form>
        <button onclick="openAddModal()" 
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
          ➕ Add Faculty
        </button>
      </div>
    </div>

    <!-- ✅ FACULTY TABLE -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-md p-6">
      <table class="min-w-full border">
        <thead class="bg-green-100 text-green-800">
          <tr>
            <th class="py-2 px-4 border">First Name</th>
            <th class="py-2 px-4 border">Middle Initial</th>
            <th class="py-2 px-4 border">Last Name</th>
            <th class="py-2 px-4 border">Department</th>
            <th class="py-2 px-4 border">Contact</th>
            <th class="py-2 px-4 border">Email</th>
            <th class="py-2 px-4 border">Address</th>
            <th class="py-2 px-4 border">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr class="border-b hover:bg-green-50">
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['first_name']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['middle_initial']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['last_name']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['department']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['contact']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['email']) ?></td>
              <td class="py-2 px-4 border"><?= htmlspecialchars($row['address']) ?></td>
              <td class="py-2 px-4 border text-center">
                <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 transition"
                        onclick="openModal('<?= $row['id'] ?>')">
                  Medical History
                </button>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- ✅ ADD FACULTY MODAL -->
  <div id="addFacultyModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-xl w-[450px] shadow-lg">
      <h2 class="text-2xl font-bold text-green-700 mb-4 text-center">Add Faculty</h2>
      <form method="POST" class="space-y-3">
        <input type="text" name="first_name" placeholder="First Name" required class="w-full border p-2 rounded">
        <input type="text" name="middle_initial" placeholder="Middle Initial" maxlength="1" class="w-full border p-2 rounded">
        <input type="text" name="last_name" placeholder="Last Name" required class="w-full border p-2 rounded">
        <input type="text" name="department" placeholder="Department" required class="w-full border p-2 rounded">
        <input type="text" name="contact" placeholder="Contact" class="w-full border p-2 rounded">
        <input type="email" name="email" placeholder="Email" class="w-full border p-2 rounded">
        <input type="text" name="address" placeholder="Address" class="w-full border p-2 rounded">

        <div class="flex justify-end gap-2 mt-4">
          <button type="button" onclick="closeAddModal()" 
                  class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
            Cancel
          </button>
          <button type="submit" name="add_faculty" 
                  class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Add
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ✅ MEDICAL HISTORY MODAL -->
  <div id="medicalModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-xl w-1/2 shadow-lg">
      <h2 class="text-2xl font-bold text-green-700 mb-4">Medical History</h2>
      <div id="medicalContent" class="mb-4 text-gray-700">Loading...</div>
      <button onclick="closeModal()" 
              class="mt-2 bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
        Close
      </button>
    </div>
  </div>

  <!-- ✅ SCRIPT -->
  <script>
    function openAddModal() {
      document.getElementById("addFacultyModal").classList.remove("hidden");
    }
    function closeAddModal() {
      document.getElementById("addFacultyModal").classList.add("hidden");
    }

    function openModal(facultyId) {
      document.getElementById("medicalModal").classList.remove("hidden");
      fetch("get_medical_history.php?faculty_id=" + facultyId)
        .then(res => res.text())
        .then(data => {
          document.getElementById("medicalContent").innerHTML = data;
        });
    }
    function closeModal() {
      document.getElementById("medicalModal").classList.add("hidden");
    }
  </script>

</body>
</html>
