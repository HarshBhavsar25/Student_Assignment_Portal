<?php
// teacher/dashboard.php
require_once '../includes/auth_check.php';
requireTeacher();
require_once '../config/db.php';

$teacher_id = $_SESSION['user_id'];

// Analytics queries
$totalAssignments = $pdo->prepare("SELECT COUNT(*) FROM assignments WHERE teacher_id = ?");
$totalAssignments->execute([$teacher_id]);
$totalAssignments = $totalAssignments->fetchColumn();

// Submissions for my assignments
$totalSubmissions = $pdo->prepare("SELECT COUNT(*) FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE a.teacher_id = ?");
$totalSubmissions->execute([$teacher_id]);
$totalSubmissions = $totalSubmissions->fetchColumn();

// Pending Grading
$pendingGrading = $pdo->prepare("SELECT COUNT(*) FROM submissions s 
    JOIN assignments a ON s.assignment_id = a.id 
    LEFT JOIN grades g ON s.id = g.submission_id 
    WHERE a.teacher_id = ? AND g.id IS NULL");
$pendingGrading->execute([$teacher_id]);
$pendingGrading = $pendingGrading->fetchColumn();

// My Assignments
$stmt = $pdo->prepare("SELECT a.*, (SELECT COUNT(*) FROM submissions WHERE assignment_id = a.id) as sub_count FROM assignments a WHERE a.teacher_id = ? ORDER BY a.created_at DESC");
$stmt->execute([$teacher_id]);
$assignments = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Teacher Dashboard</h1>
        <p class="mt-2 text-sm text-gray-600">Manage your assignments and student submissions.</p>
    </div>
    <a href="create_assignment.php" class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700 text-sm">Create New Assignment</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">My Assignments</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900"><?php echo $totalAssignments; ?></dd>
        </div>
    </div>
    
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Total Submissions</dt>
            <dd class="mt-1 text-3xl font-semibold text-indigo-600"><?php echo $totalSubmissions; ?></dd>
        </div>
    </div>
    
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Pending Grading</dt>
            <dd class="mt-1 text-3xl font-semibold text-red-600"><?php echo $pendingGrading; ?></dd>
        </div>
    </div>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-md">
    <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Your Assignments</h3>
    </div>
    <ul class="divide-y divide-gray-200">
        <?php foreach ($assignments as $a): ?>
            <li>
                <a href="view_submissions.php?id=<?php echo $a['id']; ?>" class="block hover:bg-gray-50">
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-indigo-600 truncate"><?php echo htmlspecialchars($a['title']); ?></p>
                            <div class="ml-2 flex-shrink-0 flex">
                                <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    <?php echo $a['sub_count']; ?> Submissions
                                </p>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-500">
                                    Deadline: <?php echo date('M j, Y, g:i a', strtotime($a['deadline'])); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </li>
        <?php endforeach; ?>
        <?php if (empty($assignments)): ?>
            <li class="px-4 py-4 sm:px-6 text-sm text-gray-500">You haven't created any assignments yet.</li>
        <?php endif; ?>
    </ul>
</div>

<?php include '../includes/footer.php'; ?>
