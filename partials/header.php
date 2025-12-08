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
  <title>Sekolah Dasar Teknologi Meddina</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="/assets/styles.css">
  <link rel="icon" href="/assets/images/aldenaire-logo.svg" type="image/svg+xml">
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
<header class="bg-[#182c50] shadow sticky top-0 z-50 text-white">
  <div class="max-w-6xl mx-auto px-4 md:px-8">
    <nav class="flex items-center justify-between h-16">
      <a href="/home.php" class="flex items-center gap-3">
        <img src="/assets/images/aldenaire-logo.svg" alt="Aldenaire Logo" class="w-10 h-10">
        <div>
          <div class="text-lg font-semibold">Sekolah Dasar Teknologi Aldenaire</div>
          <div class="text-xs text-white">Best #1 School in Southeast Asian</div>
        </div>
      </a>

      <div class="hidden md:flex items-center gap-4 text-sm">
        <a href="/home.php#about" class="hover:text-[#182c50] hover:scale-105 transition duration-300 active:scale-95 hover:bg-white hover:text-[#182c50] px-2 py-2 rounded-md">Tentang</a>
        <a href="/programs.php" class="hover:text-[#182c50] hover:scale-105 transition duration-300 active:scale-95 hover:bg-white hover:text-[#182c50] px-2 py-2 rounded-md">Program</a>
        <a href="/gallery.php" class="hover:text-[#182c50] hover:scale-105 transition duration-300 active:scale-95 hover:bg-white hover:text-[#182c50] px-2 py-2 rounded-md">Galeri</a>
        <a href="/contact.php" class="hover:text-[#182c50] hover:scale-105 transition duration-300 active:scale-95 hover:bg-white hover:text-[#182c50] px-2 py-2 rounded-md">Kontak</a>
      </div>

      <div class="flex items-center gap-4">
        <?php if ($me): ?>
          <a href="/dashboard.php" class="text-sm px-3 py-2 rounded-md hover:scale-105 transition duration-300 active:scale-95">Halo, <?php echo htmlspecialchars($me['name']); ?></a>
          <a href="/logout.php" id="logout-btn" class="px-4 py-2 bg-white text-[#182c50] rounded-lg shadow hover:shadow-md transition duration-300 hover:scale-105 active:scale-95 hover:shadow-red-200 hover:bg-red-500">Keluar</a>
        <?php else: ?>
          <a href="/login.php" class="px-4 py-2 bg-white text-[#182c50] rounded-lg shadow hover:shadow-md transition duration-300 hover:scale-105 active:scale-95 hover:shadow-white hover:shadow-green-200 hover:bg-green-500">Masuk</a>
        <?php endif; ?>
      </div>
    </nav>
  </div>
</header>
<main class="pt-6">
