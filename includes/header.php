<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['user_role'] ?? '';
$userName = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Assignment Portal</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom tweaks */
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

<nav class="bg-indigo-600 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <a href="/student_assignment_portal/" class="text-white font-bold text-xl">EduPortal</a>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <?php if ($isLoggedIn): ?>
                        <?php if ($userRole === 'admin'): ?>
                            <a href="/student_assignment_portal/admin/dashboard.php" class="text-gray-300 hover:bg-indigo-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                            <a href="/student_assignment_portal/admin/manage_users.php" class="text-gray-300 hover:bg-indigo-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Users</a>
                            <a href="/student_assignment_portal/admin/all_assignments.php" class="text-gray-300 hover:bg-indigo-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Assignments</a>
                        <?php elseif ($userRole === 'teacher'): ?>
                            <a href="/student_assignment_portal/teacher/dashboard.php" class="text-gray-300 hover:bg-indigo-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                            <a href="/student_assignment_portal/teacher/create_assignment.php" class="text-gray-300 hover:bg-indigo-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Create Assignment</a>
                        <?php elseif ($userRole === 'student'): ?>
                            <a href="/student_assignment_portal/student/dashboard.php" class="text-gray-300 hover:bg-indigo-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <?php endif; ?>
                        
                        <div class="ml-4 flex items-center md:ml-6">
                            <span class="text-indigo-200 text-sm mr-4">User: <?php echo htmlspecialchars($userName); ?> (<?php echo ucfirst($userRole); ?>)</span>
                            <a href="/student_assignment_portal/auth/logout.php" class="bg-indigo-700 hover:bg-indigo-800 text-white px-3 py-2 rounded-md text-sm font-medium">Logout</a>
                        </div>
                    <?php else: ?>
                        <a href="/student_assignment_portal/auth/login.php" class="text-gray-300 hover:bg-indigo-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Login</a>
                        <a href="/student_assignment_portal/auth/register.php" class="bg-indigo-500 hover:bg-indigo-400 text-white px-3 py-2 rounded-md text-sm font-medium">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow w-full max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
