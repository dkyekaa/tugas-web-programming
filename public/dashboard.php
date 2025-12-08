<?php
require_once __DIR__ . '/../src/lib.php';
require_login();

$me = current_user();
if (isset($_SESSION['flash_login_success'])) {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Login Berhasil',
                text: 'Selamat datang ke dashboard!',
                icon: 'success'
            });
        });
    </script>";
    unset($_SESSION['flash_login_success']);
}
$isAdmin = $me['email'] === 'admin@aldenaire.sch.id';
$error = null;
$success = null;

// Handle Admin Actions
if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if ($name && $email && $password) {
            if (register_user($name, $email, $password)) {
                $success = "User created successfully.";
            } else {
                $error = "User already exists.";
            }
        } else {
            $error = "All fields are required.";
        }
    } elseif ($action === 'update') {
        $old_email = $_POST['old_email'] ?? '';
        $name = $_POST['name'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (isset($_SESSION['users'][$old_email])) {
            $_SESSION['users'][$old_email]['name'] = $name;
            if (!empty($password)) {
                 $_SESSION['users'][$old_email]['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
            $success = "User updated successfully.";
        } else {
            $error = "User not found.";
        }
    } elseif ($action === 'delete') {
         $email = $_POST['del_email'] ?? '';
         if ($email === $me['email']) {
             $error = "You cannot delete your own account.";
         } elseif (isset($_SESSION['users'][$email])) {
             unset($_SESSION['users'][$email]);
             $success = "User deleted successfully.";
         } else {
             $error = "User not found.";
         }
    }
}

include __DIR__ . '/../partials/header.php';
?>

<section class="max-w-6xl mx-auto px-4 md:px-8 py-12">
  <div class="bg-white rounded-2xl p-8 shadow">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold">Dashboard</h3>
        <?php if ($isAdmin): ?>
            <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded">Admin Mode</span>
        <?php endif; ?>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <p class="text-sm text-gray-600">Halo, <?php echo htmlspecialchars($me['name']); ?>.</p>

    <?php if ($isAdmin): ?>
        <!-- Admin View -->
        <div class="mt-8">
            <h4 class="text-lg font-semibold mb-4">User Management</h4>
            
            <!-- Create User Form -->
            <div class="mb-8 p-4 border border-gray-200 rounded-lg bg-gray-50">
                <h5 class="font-medium mb-3">Add New User</h5>
                <form method="POST" class="flex flex-wrap gap-4 items-end">
                    <input type="hidden" name="action" value="create">
                    <div>
                        <label class="block text-xs text-gray-500">Name</label>
                        <input type="text" name="name" required class="border rounded px-2 py-1">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Email</label>
                        <input type="email" name="email" required class="border rounded px-2 py-1">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500">Password</label>
                        <input type="password" name="password" required class="border rounded px-2 py-1">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-1.5 rounded hover:bg-indigo-700">Add</button>
                </form>
            </div>

            <!-- User List -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($_SESSION['users'] as $email => $user): ?>
                        <tr>
                            <form method="POST" class="contents">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="old_email" value="<?php echo htmlspecialchars($email); ?>">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="border-b border-gray-300 focus:border-indigo-500 outline-none">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                                    <input type="password" name="password" placeholder="New Pass (Opt)" class="border rounded px-2 py-1 text-xs w-24">
                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900">Update</button>
                                    
                                    <?php if ($email !== $me['email']): ?>
                                        <button type="submit" form="del-<?php echo md5($email); ?>" class="text-red-600 hover:text-red-900 ml-2">Delete</button>
                                    <?php endif; ?>
                                </td>
                            </form>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <!-- Hidden Delete Forms to avoid nesting forms -->
                 <?php foreach ($_SESSION['users'] as $email => $user): ?>
                    <?php if ($email !== $me['email']): ?>
                        <form id="del-<?php echo md5($email); ?>" method="POST" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="del_email" value="<?php echo htmlspecialchars($email); ?>">
                        </form>
                    <?php endif; ?>
                 <?php endforeach; ?>
            </div>
        </div>

    <?php else: ?>
        <!-- Regular User View -->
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
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
