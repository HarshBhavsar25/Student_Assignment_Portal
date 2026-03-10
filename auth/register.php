<?php
// auth/register.php
session_start();
require_once '../config/db.php';

$isAdmin = isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if (isset($_SESSION['user_id']) && !$isAdmin) {
    header("Location: ../index.php"); // or respective dashboard
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student'; // Default to student

    $validRoles = ['teacher', 'student'];
    if ($isAdmin) {
        $validRoles[] = 'admin';
    }

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif (!in_array($role, $validRoles)) {
        $error = "Invalid role selected.";
    } else {
        // Check if username/email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $error = "Username or Email already exists.";
        } else {
            // Insert new user
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $insert = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
            if ($insert->execute([$username, $email, $hash, $role])) {
                $success = $isAdmin ? "User added successfully!" : "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="flex items-center justify-center pt-10">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800"><?php echo $isAdmin ? 'Add New User' : 'Register for EduPortal'; ?></h2>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?php echo htmlspecialchars($success); ?></span>
            </div>
            <div class="text-center mb-4">
                <?php if ($isAdmin): ?>
                    <a href="../admin/manage_users.php" class="text-indigo-600 font-medium hover:text-indigo-800">Return to Manage Users</a>
                <?php else: ?>
                    <a href="login.php" class="text-indigo-600 font-medium hover:text-indigo-800">Go to Login</a>
                <?php endif; ?>
            </div>
        <?php else: ?>

        <form method="POST" action="register.php" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" name="username" id="username" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required>
            </div>
            
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required>
            </div>
            
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700">Register As</label>
                <select name="role" id="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                    <?php if ($isAdmin): ?>
                    <option value="admin">Admin</option>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Register
                </button>
            </div>
        </form>
        
        <?php endif; ?>

        <?php if (!$isAdmin): ?>
        <div class="mt-4 text-center">
            <p class="text-sm text-gray-600">Already have an account? <a href="login.php" class="font-medium text-indigo-600 hover:text-indigo-500">Sign in</a>.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
