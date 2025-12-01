<?php
// partials/header.php
require_once __DIR__ . '/../src/lib.php';
$me = current_user();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SD Aldenaire</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/assets/styles.css">
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
<header class="bg-white shadow sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-4 md:px-8">
    <nav class="flex items-center justify-between h-16">
      <a href="/home.php" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center font-bold text-white" style="background:linear-gradient(135deg,#7c3aed,#4f46e5)">SD</div>
        <div>
          <div class="text-lg font-semibold">SD Aldenaire</div>
          <div class="text-xs text-gray-500">Sekolah Dasar — Kreatif & Modern</div>
        </div>
      </a>

      <div class="hidden md:flex items-center gap-8 text-sm">
        <a href="/home.php#about" class="hover:text-indigo-600">Tentang</a>
        <a href="/programs.php" class="hover:text-indigo-600">Program</a>
        <a href="/gallery.php" class="hover:text-indigo-600">Galeri</a>
        <a href="/contact.php" class="hover:text-indigo-600">Kontak</a>
      </div>

      <div class="flex items-center gap-4">
        <?php if ($me): ?>
          <a href="/dashboard.php" class="text-sm px-3 py-2 rounded-md hover:bg-gray-100"><?php echo htmlspecialchars($me['name']); ?></a>
          <a href="/logout.php" class="px-4 py-2 bg-gray-100 rounded-md">Keluar</a>
        <?php else: ?>
          <a href="/login.php" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700">Masuk</a>
        <?php endif; ?>
      </div>
    </nav>
  </div>
</header>
<main class="pt-6">
