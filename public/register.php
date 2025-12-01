<?php
require_once __DIR__ . '/../src/lib.php';
include __DIR__ . '/../partials/header.php';

$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
  $password = $_POST['password'] ?? '';
  $password2 = $_POST['password2'] ?? '';

  if ($name === '') $errors[] = 'Nama harus diisi.';
  if (!$email) $errors[] = 'Email tidak valid.';
  if ($password === '') $errors[] = 'Password harus diisi.';
  if ($password !== $password2) $errors[] = 'Password tidak sama.';

  if (empty($errors)) {
    if (register_user($name, $email, $password)) {
      $success = true;
    } else {
      $errors[] = 'Akun dengan email tersebut sudah terdaftar.';
    }
  }
}
?>
<section class="max-w-2xl mx-auto px-4 md:px-8 py-12">
  <div class="bg-white rounded-2xl p-8 shadow">
    <h3 class="text-xl font-bold">Daftar</h3>
    <p class="text-sm text-gray-600 mt-2">Buat akun baru (disimpan di session). Tidak ada database.</p>

    <?php if ($errors): ?>
      <div class="mt-4 text-sm text-red-600">
        <?php foreach($errors as $e) echo "<div>• ".htmlspecialchars($e)."</div>"; ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="mt-4 text-sm text-green-600">Pendaftaran berhasil — silakan <a href="/login.php" class="text-indigo-600">masuk</a>.</div>
    <?php endif; ?>

    <form method="POST" class="mt-6 grid gap-4">
      <input name="name" type="text" placeholder="Nama" class="p-3 rounded-lg border" required>
      <input name="email" type="email" placeholder="Email" class="p-3 rounded-lg border" required>
      <input name="password" type="password" placeholder="Password" class="p-3 rounded-lg border" required>
      <input name="password2" type="password" placeholder="Konfirmasi Password" class="p-3 rounded-lg border" required>
      <div class="flex justify-end">
        <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Daftar</button>
      </div>
    </form>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
