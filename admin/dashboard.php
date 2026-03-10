<?php
// admin/dashboard.php
require_once '../includes/auth_check.php';
requireAdmin();
require_once '../config/db.php';

// Analytics queries
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalTeachers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='teacher'")->fetchColumn();
$totalStudents = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$totalAssignments = $pdo->query("SELECT COUNT(*) FROM assignments")->fetchColumn();
$totalSubmissions = $pdo->query("SELECT COUNT(*) FROM submissions")->fetchColumn();
$pendingGrading = $pdo->query("SELECT COUNT(*) FROM submissions s LEFT JOIN grades g ON s.id = g.submission_id WHERE g.id IS NULL")->fetchColumn();

// Recent Activity
$recentSubmissions = $pdo->query("SELECT s.id, u.username, a.title, s.submitted_at 
    FROM submissions s 
    JOIN users u ON s.student_id = u.id 
    JOIN assignments a ON s.assignment_id = a.id 
    ORDER BY s.submitted_at DESC LIMIT 5")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
    <p class="mt-2 text-sm text-gray-600">Overview of system activity and statistics.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900"><?php echo $totalUsers; ?></dd>
            <div class="mt-2 text-sm text-gray-500">
                <span><?php echo $totalTeachers; ?> Teachers</span> | <span><?php echo $totalStudents; ?> Students</span>
            </div>
        </div>
    </div>
    
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Total Assignments</dt>
            <dd class="mt-1 text-3xl font-semibold text-indigo-600"><?php echo $totalAssignments; ?></dd>
        </div>
    </div>
    
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Submissions</dt>
            <dd class="mt-1 text-3xl font-semibold text-green-600"><?php echo $totalSubmissions; ?></dd>
            <div class="mt-2 text-sm text-gray-500">
                <span class="text-red-500"><?php echo $pendingGrading; ?> pending grading</span>
            </div>
        </div>
    </div>
</div>

<div class="bg-white shadow rounded-lg pb-4">
    <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Submissions</h3>
    </div>
    <div class="px-4 sm:px-6 mt-4">
        <?php if ($recentSubmissions): ?>
            <ul class="divide-y divide-gray-200">
                <?php foreach ($recentSubmissions as $sub): ?>
                    <li class="py-4 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($sub['username']); ?> submitted "<?php echo htmlspecialchars($sub['title']); ?>"</span>
                            <span class="text-sm text-gray-500"><?php echo date('M j, Y, g:i a', strtotime($sub['submitted_at'])); ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="text-sm text-gray-500">No recent submissions.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
