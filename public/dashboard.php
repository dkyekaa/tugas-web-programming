<?php
require_once __DIR__ . '/../src/lib.php';
require_login();
include __DIR__ . '/../partials/header.php';
$me = current_user();
?>
<section class="max-w-6xl mx-auto px-4 md:px-8 py-12">
  <div class="bg-white rounded-2xl p-8 shadow">
    <h3 class="text-xl font-bold">Dashboard</h3>
    <p class="text-sm text-gray-600 mt-2">Halo, <?php echo htmlspecialchars($me['name']); ?>. Ini area pengguna.</p>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="p-4 border rounded-lg">
        <div class="font-semibold">Profil</div>
        <div class="text-sm text-gray-600 mt-2">Email: <?php echo htmlspecialchars($me['email']); ?></div>
        <div class="mt-3">
          <a href="/profile.php" class="px-3 py-2 border rounded">Edit Profil</a>
        </div>
      </div>

      <div class="p-4 border rounded-lg">
        <div class="font-semibold">Akun Tersimpan</div>
        <div class="text-sm text-gray-600 mt-2">Jumlah akun tersimpan di session: <?php echo count($_SESSION['users'] ?? []); ?></div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
