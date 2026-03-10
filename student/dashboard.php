<?php
// student/dashboard.php
require_once '../includes/auth_check.php';
requireStudent();
require_once '../config/db.php';

$student_id = $_SESSION['user_id'];

// Get all assignments with submission and grade status
$query = "
    SELECT a.*, u.username as teacher_name, 
           s.id as submission_id, s.submitted_at, 
           g.grade, g.feedback
    FROM assignments a
    JOIN users u ON a.teacher_id = u.id
    LEFT JOIN submissions s ON a.id = s.assignment_id AND s.student_id = ?
    LEFT JOIN grades g ON s.id = g.submission_id
    ORDER BY a.deadline ASC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$student_id]);
$assignments = $stmt->fetchAll();

// Analytics
$totalAssignments = count($assignments);
$submitted = 0;
$pending = 0;

foreach ($assignments as $a) {
    if ($a['submission_id']) {
        $submitted++;
    } else {
        $pending++;
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Student Dashboard</h1>
    <p class="mt-2 text-sm text-gray-600">Track your assignments, deadlines, and grades.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Total Assignments</dt>
            <dd class="mt-1 text-3xl font-semibold text-gray-900"><?php echo $totalAssignments; ?></dd>
        </div>
    </div>
    
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Submitted</dt>
            <dd class="mt-1 text-3xl font-semibold text-green-600"><?php echo $submitted; ?></dd>
        </div>
    </div>
    
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <dt class="text-sm font-medium text-gray-500 truncate">Pending</dt>
            <dd class="mt-1 text-3xl font-semibold text-red-600"><?php echo $pending; ?></dd>
        </div>
    </div>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-md">
    <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Your Assignments List</h3>
    </div>
    <ul class="divide-y divide-gray-200">
        <?php foreach ($assignments as $a): ?>
            <?php 
                $isClosed = strtotime($a['deadline']) < time();
                $isSubmitted = !empty($a['submission_id']);
                $hasGrade = !empty($a['grade']);
            ?>
            <li>
                <a href="view_assignment.php?id=<?php echo $a['id']; ?>" class="block hover:bg-gray-50">
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-indigo-600 truncate"><?php echo htmlspecialchars($a['title']); ?></p>
                            <div class="ml-2 flex-shrink-0 flex">
                                <?php if ($hasGrade): ?>
                                    <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Graded: <?php echo htmlspecialchars($a['grade']); ?>
                                    </p>
                                <?php elseif ($isSubmitted): ?>
                                    <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Submitted
                                    </p>
                                <?php elseif ($isClosed): ?>
                                    <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Missed / Closed
                                    </p>
                                <?php else: ?>
                                    <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Pending
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-500">
                                    Teacher: <?php echo htmlspecialchars($a['teacher_name']); ?>
                                </p>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                <p>
                                    Deadline: <time datetime="<?php echo $a['deadline']; ?>"><?php echo date('M j, Y, g:i a', strtotime($a['deadline'])); ?></time>
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </li>
        <?php endforeach; ?>
        <?php if (empty($assignments)): ?>
            <li class="px-4 py-4 sm:px-6 text-sm text-gray-500">No assignments available.</li>
        <?php endif; ?>
    </ul>
</div>

<?php include '../includes/footer.php'; ?>
