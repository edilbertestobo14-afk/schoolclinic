
<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SchoolPro - Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      <!-- Logo -->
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
  <aside id="sidebar" class="hidden lg:flex w-64 bg-green-700 text-white flex-col shadow-lg fixed top-16 bottom-0">
    <!-- Sidebar Logo -->
    <div class="p-6 text-2xl font-bold border-b border-green-600 text-center">
      🏫 SchoolClinicPro
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
      <a href="dashboard.php" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 font-semibold shadow-sm">
        📊 Dashboard
      </a>
      <a href="clinicrecords.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 hover:translate-x-1 transition">
        📚 Clinic Records
      </a>
      <a href="students.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 hover:translate-x-1 transition">
        🎓 Students
      </a>
      <a href="faculty.php" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 hover:translate-x-1 transition">
        👨‍🏫 Faculty
      </a>
      <a href="#" class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-green-600 hover:translate-x-1 transition">
        ⚙️ Settings
      </a>
    </nav>

    <!-- Logout -->
    <a href="#" onclick="logout()" 
       class="mt-auto block px-4 py-2 m-4 rounded-lg bg-red-500 hover:bg-red-600 text-center font-semibold shadow-md">
       Logout
    </a>
  </aside>

  <!-- ✅ Main Content -->
  <main class="flex-1 p-6 overflow-y-auto mt-16 lg:ml-64">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
      <div class="bg-white p-6 rounded-xl shadow text-center">
        <h3 class="text-gray-500 text-sm">Total Students</h3>
        <p class="text-2xl font-bold text-green-700">1,245</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow text-center">
        <h3 class="text-gray-500 text-sm">Faculty Members</h3>
        <p class="text-2xl font-bold text-green-700">12</p>
      </div>
    </div>

    <!-- Chart Card: Monthly Student Records -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
      <h2 class="text-lg font-semibold text-gray-700 mb-4 text-center">
        Monthly Student Records (2025)
      </h2>
      <div class="h-96">
        <canvas id="studentChart"></canvas>
      </div>
    </div>

    <!-- Chart Card: Monthly Faculty Records -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
      <h2 class="text-lg font-semibold text-gray-700 mb-4 text-center">
        Monthly Faculty Records (2025)
      </h2>
      <div class="h-96">
        <canvas id="facultyChart"></canvas>
      </div>
    </div>

  </main>

  <!-- ✅ Scripts -->
  <script>
    // Logout Function
    function logout() {
      localStorage.clear();
      sessionStorage.clear();
      window.location.href = "index.php"; 
    }

    // Sidebar toggle (for mobile)
    const menuBtn = document.getElementById("menu-btn");
    const sidebar = document.getElementById("sidebar");
    menuBtn.addEventListener("click", () => {
      sidebar.classList.toggle("hidden");
    });

    // Chart.js: Student Records
    const studentCtx = document.getElementById('studentChart').getContext('2d');
    new Chart(studentCtx, {
      type: 'line',
      data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
          label: 'Student Records',
          data: [80, 120, 150, 200, 180, 220, 210, 230],
          borderColor: 'rgba(16, 185, 129, 1)',
          backgroundColor: 'rgba(16, 185, 129, 0.2)',
          borderWidth: 2,
          fill: true,
          tension: 0.3,
          pointRadius: 5,
          pointBackgroundColor: 'rgba(16, 185, 129, 1)'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
      }
    });

    // Chart.js: Faculty Records
    const facultyCtx = document.getElementById('facultyChart').getContext('2d');
    new Chart(facultyCtx, {
      type: 'line',
      data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
          label: 'Faculty Records',
          data: [5, 6, 8, 7, 9, 10, 11, 10],
          borderColor: 'rgba(59, 130, 246, 1)',
          backgroundColor: 'rgba(59, 130, 246, 0.2)',
          borderWidth: 2,
          fill: true,
          tension: 0.3,
          pointRadius: 5,
          pointBackgroundColor: 'rgba(59, 130, 246, 1)'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
      }
    });

    
  </script>
</body>
</html>
