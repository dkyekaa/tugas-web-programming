<?php
require_once __DIR__ . '/../src/lib.php';
include __DIR__ . '/../partials/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
  $password = $_POST['password'] ?? '';
  if (!$email) $errors[] = 'Email tidak valid.';
  if (!$password) $errors[] = 'Password harus diisi.';
  if (empty($errors)) {
    if (attempt_login($email, $password)) {
      $redirect = $_SESSION['redirect_after_login'] ?? '/dashboard.php';
      unset($_SESSION['redirect_after_login']);
      $_SESSION['flash_login_success'] = true;
      header('Location: ' . $redirect);
      exit;
    } else {
      $errors[] = 'Email atau password salah.';
    }
  }
}
?>
<section class="max-w-2xl mx-auto px-4 md:px-8 py-12">
  <div class="bg-white rounded-2xl p-8 shadow">
    <h3 class="text-xl font-bold">Masuk</h3>
    <p class="text-sm text-gray-600 mt-2">Masuk menggunakan akun yang tersimpan di session.</p>

    <?php if ($errors): ?>
      <div class="mt-4 text-sm text-red-600">
        <?php foreach($errors as $e) echo "<div>• ".htmlspecialchars($e)."</div>"; ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="mt-6 grid gap-4">
      <input name="email" type="email" placeholder="Email" class="p-3 rounded-lg border" required>
      <input name="password" type="password" placeholder="Password" class="p-3 rounded-lg border" required>
      <div class="flex justify-between items-center">
        <a href="/register.php" class="text-sm text-indigo-600">Belum punya akun? Daftar</a>
        <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Masuk</button>
      </div>
    </form>
  </div>
</section>
</section>
<?php 
if (isset($_GET['logged_out'])) {
    echo "<script>
        Swal.fire({
            title: 'Logout Berhasil',
            text: 'Anda sudah Logout!',
            icon: 'success'
        });
    </script>";
}
include __DIR__ . '/../partials/footer.php'; 
?>
