
<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SchoolPro - Clinic Records</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex bg-green-50">
  
  <!-- ✅ Top Header -->
  <header class="fixed top-0 left-0 right-0 h-16 bg-white shadow-md flex items-center justify-between px-6 z-50">
    <!-- Logo + Hamburger -->
    <div class="flex items-center gap-3">
      <!-- Hamburger (Mobile only) -->
      <button id="menu-btn" class="lg:hidden flex flex-col justify-center items-center w-10 h-10 space-y-1">
        <span class="block w-6 h-0.5 bg-gray-800 rounded"></span>
        <span class="block w-6 h-0.5 bg-gray-800 rounded"></span>
        <span class="block w-6 h-0.5 bg-gray-800 rounded"></span>
      </button>
      <img src="logo.png" alt="Logo" class="h-8 w-8">
      <span class="text-lg font-bold text-green-700">SchoolClinicPro</span>
    </div>

    <!-- Admin Info -->
    <div class="flex items-center gap-3">
      <img src="admin.jpg" alt="Admin" class="h-10 w-10 rounded-full border border-gray-300">
      <span class="text-gray-700 font-medium">Glaiza Mae Palmamento</span>
    </div>
  </header>

  <!-- ✅ Sidebar -->
  <aside id="sidebar" 
    class="hidden lg:flex fixed top-16 left-0 w-64 bg-green-700 text-white flex-col shadow-lg h-[calc(100%-4rem)] z-50">
    <!-- Logo -->
    <div class="p-6 text-2xl font-bold border-b border-green-600 text-center">
      🏫 SchoolClinicPro
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
      <a href="dashboard.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        📊 Dashboard
      </a>
      <a href="clinicrecords.php" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 font-semibold shadow-sm">
        🏥 Clinic Records
      </a>
      <a href="students.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        🎓 Students
      </a>
      <a href="faculty.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        👩‍🏫 Faculty
      </a>
      <a href="#" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 transition">
        ⚙️ Settings
      </a>
    </nav>

    <!-- Logout -->
    <a href="#" onclick="logout()" 
       class="block px-4 py-2 m-4 rounded-lg bg-red-500 hover:bg-red-600 text-center font-semibold shadow-md">
       Logout
    </a>
  </aside>

  <!-- ✅ Main content -->
  <main class="flex-1 mt-16 lg:ml-64 p-6 overflow-y-auto">
    <!-- Top bar -->
    <header class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-gray-800">Clinic Records</h1>
      <div class="flex items-center gap-3">
        <span class="font-medium">Admin</span>
        <img src="https://via.placeholder.com/40" alt="User" class="rounded-full">
      </div>
    </header>

    <!-- Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-6">
      <div class="bg-white p-6 rounded-xl shadow text-center hover:-translate-y-1 transition">
        <h3 class="text-gray-500 text-sm mb-2">Students</h3>
        <p class="text-2xl font-bold text-green-700">120</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow text-center hover:-translate-y-1 transition">
        <h3 class="text-gray-500 text-sm mb-2">Records</h3>
        <p class="text-2xl font-bold text-green-700">45</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow text-center hover:-translate-y-1 transition">
        <h3 class="text-gray-500 text-sm mb-2">Faculty</h3>
        <p class="text-2xl font-bold text-green-700">12</p>
      </div>
    </section>

    <!-- Table -->
    <section class="bg-white rounded-xl shadow-lg p-6">
      <h2 class="text-lg font-semibold text-gray-700 mb-4">Recent Records</h2>
      <div class="overflow-x-auto">
        <table class="w-full border-collapse">
          <thead class="bg-gray-100 text-gray-700 sticky top-0 z-10">
            <tr>
              <th class="p-3 text-left">Time</th>
              <th class="p-3 text-left">Date</th>
              <th class="p-3 text-left">Name of Student/Personnel</th>
              <th class="p-3 text-left">Age</th>
              <th class="p-3 text-left">Course & Year</th>
              <th class="p-3 text-left">Chief Complaint</th>
              <th class="p-3 text-left">Treatment Given</th>
            </tr>
          </thead>
          <tbody>
            <tr class="odd:bg-gray-50">
              <td class="p-3">09:30 AM</td>
              <td class="p-3">Aug 12, 2025</td>
              <td class="p-3">John Doe</td>
              <td class="p-3">20</td>
              <td class="p-3">BSIT 3rd Year</td>
              <td class="p-3">Headache</td>
              <td class="p-3">Paracetamol 500mg</td>
            </tr>
            <tr class="odd:bg-gray-50">
              <td class="p-3">11:15 AM</td>
              <td class="p-3">Aug 14, 2025</td>
              <td class="p-3">Jane Roe</td>
              <td class="p-3">19</td>
              <td class="p-3">BSED 2nd Year</td>
              <td class="p-3">Fever</td>
              <td class="p-3">Temp check, advised rest</td>
            </tr>
            <tr class="odd:bg-gray-50">
              <td class="p-3">01:45 PM</td>
              <td class="p-3">Aug 15, 2025</td>
              <td class="p-3">Michael Lee</td>
              <td class="p-3">22</td>
              <td class="p-3">Faculty</td>
              <td class="p-3">Cough & Cold</td>
              <td class="p-3">Cough syrup, hydration</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- ✅ Scripts -->
  <script>
    // Logout function
    function logout() {
      localStorage.removeItem('isLoggedIn');
      window.location.href = 'index.php';
    }

  

    // Toggle sidebar on mobile
    const menuBtn = document.getElementById("menu-btn");
    const sidebar = document.getElementById("sidebar");

    menuBtn.addEventListener("click", () => {
      sidebar.classList.toggle("hidden");
    });
  </script>
</body>
</html>
