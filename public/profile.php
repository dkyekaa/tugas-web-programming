<?php
require_once __DIR__ . '/../src/lib.php';
require_login();
include __DIR__ . '/../partials/header.php';

$me = current_user();
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    
    if ($name === '') {
        $errors[] = 'Nama tidak boleh kosong.';
    }
    
    if (empty($errors)) {
        // update both users store and auth
        $email = $me['email'];
        if (isset($_SESSION['users'][$email])) {
            $_SESSION['users'][$email]['name'] = $name;
            $_SESSION['auth']['name'] = $name;
            $me = current_user();
            $success = true;
        }
    }
}
?>

<section class="max-w-2xl mx-auto px-4 md:px-8 py-12">
    <div class="bg-white rounded-2xl p-8 shadow">
        <h3 class="text-xl font-bold">Profil</h3>
        
        <?php if ($success): ?>
            <div class="mt-3 p-3 bg-green-100 text-green-700 rounded-lg">
                Profil berhasil diperbarui.
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <?php foreach($errors as $error): ?>
                <div class="mt-2 p-3 bg-red-100 text-red-700 rounded-lg">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <form method="POST" class="mt-6 grid gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Lengkap
                </label>
                <input 
                    type="text"
                    id="name"
                    name="name" 
                    class="w-full p-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent" 
                    value="<?php echo htmlspecialchars($me['name']); ?>" 
                    required
                >
            </div>
            
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>
                <input 
                    type="email"
                    id="email"
                    class="w-full p-3 rounded-lg border bg-gray-100 text-gray-500 cursor-not-allowed" 
                    value="<?php echo htmlspecialchars($me['email']); ?>" 
                    disabled
                >
            </div>
            
            <div class="flex justify-end mt-4">
                <button 
                    type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>