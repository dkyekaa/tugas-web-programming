<?php
require_once __DIR__ . '/../src/lib.php';
include __DIR__ . '/../partials/header.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // simulation only
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $message = trim($_POST['message'] ?? '');
  if ($name && $email && $message) {
    $success = true;
  }
}
?>
<section class="max-w-4xl mx-auto px-4 md:px-8 py-12">
  <div class="bg-white rounded-2xl p-8 shadow">
    <h3 class="text-xl font-bold">Hubungi Kami</h3>
    <p class="text-sm text-gray-600 mt-2">Daftar, kunjungi, atau tanyakan program kami (simulasi kirim).</p>

    <?php if ($success): ?>
      <div class="mt-4 text-green-600">Pesan berhasil dikirim! (simulasi)</div>
    <?php endif; ?>

    <form method="POST" class="mt-6 grid gap-4">
      <input name="name" class="p-3 rounded-lg border" placeholder="Nama" required>
      <input name="email" type="email" class="p-3 rounded-lg border" placeholder="Email" required>
      <input name="subject" class="p-3 rounded-lg border" placeholder="Subjek">
      <textarea name="message" class="p-3 rounded-lg border" rows="5" placeholder="Pesan" required></textarea>
      <div class="flex justify-end">
        <button class="px-5 py-2 bg-indigo-600 text-white rounded-lg">Kirim</button>
      </div>
    </form>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
