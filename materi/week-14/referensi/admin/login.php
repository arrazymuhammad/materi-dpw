<!DOCTYPE html>
<!-- Proyek Referensi Dosen — Kedai Kopi Nusantara — Minggu 11 -->
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — Kedai Kopi Nusantara</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { primary: '#6f4e37', secondary: '#c9a876' } } } }
  </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 min-h-screen flex items-center justify-center p-4">

  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-8 w-full max-w-sm">
    <h1 class="text-2xl font-bold text-primary dark:text-secondary mb-1 text-center">Kedai Kopi Nusantara</h1>
    <p class="text-gray-500 dark:text-gray-400 text-sm text-center mb-6">Login Admin</p>

    <form action="#" method="POST" class="flex flex-col gap-4">
      <p>
        <label for="username" class="block font-semibold mb-1">Username</label><br>
        <input type="text" id="username" name="username" required
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
      </p>

      <p>
        <label for="password" class="block font-semibold mb-1">Password</label><br>
        <input type="password" id="password" name="password" required
          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
      </p>

      <button type="submit" class="bg-primary text-white py-2 rounded-lg font-semibold transition-colors duration-200 hover:bg-secondary">Masuk</button>
    </form>

    <a href="../index.php" class="block text-center text-sm text-gray-500 dark:text-gray-400 hover:underline mt-4">← Kembali ke Website</a>
  </div>

</body>
</html>
