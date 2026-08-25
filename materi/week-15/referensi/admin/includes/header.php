<!DOCTYPE html>
<!-- Proyek Referensi Dosen — Kedai Kopi Nusantara — Minggu 15 (Authentication, Admin) -->
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $judul_halaman; ?> — Admin Kedai Kopi Nusantara</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class', theme: { extend: { colors: { primary: '#6f4e37', secondary: '#c9a876' } } } }
  </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
  <div class="flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-64 md:flex-shrink-0 bg-primary dark:bg-gray-800 text-white p-4">
      <h2 class="text-xl font-bold mb-1">Admin Kedai Kopi</h2>
      <p class="text-sm opacity-80 mb-6">👤 <?php echo $_SESSION['admin_username']; ?></p>
      <nav aria-label="Navigasi admin">
        <ul class="list-none p-0 space-y-1">
          <li><a href="dashboard.php" class="block px-3 py-2 rounded-lg <?php echo ($halaman_aktif === 'dashboard') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10'; ?>">📊 Dashboard</a></li>
          <li><a href="produk.php" class="block px-3 py-2 rounded-lg <?php echo ($halaman_aktif === 'produk') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10'; ?>">☕ Produk</a></li>
        </ul>
      </nav>
      <a href="../index.php" class="block mt-8 text-sm opacity-70 hover:opacity-100">← Kembali ke Website</a>
      <a href="logout.php" class="block mt-2 text-sm opacity-70 hover:opacity-100">🚪 Logout</a>
    </aside>

    <main class="flex-grow p-6">
