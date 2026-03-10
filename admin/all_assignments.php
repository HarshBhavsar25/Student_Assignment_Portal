<?php
// admin/all_assignments.php
require_once '../includes/auth_check.php';
requireAdmin();
require_once '../config/db.php';

// Fetch all assignments with teacher name and submission counts
$query = "
    SELECT a.*, u.username as teacher_name, 
           (SELECT COUNT(*) FROM submissions WHERE assignment_id = a.id) as sub_count
    FROM assignments a
    JOIN users u ON a.teacher_id = u.id
    ORDER BY a.created_at DESC
";
$stmt = $pdo->query($query);
$assignments = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">All Assignments</h1>
    <p class="mt-2 text-sm text-gray-600">Global view of all assignments created by teachers.</p>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-md">
    <ul class="divide-y divide-gray-200">
        <?php foreach ($assignments as $a): ?>
            <li>
                <div class="px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-indigo-600 truncate"><?php echo htmlspecialchars($a['title']); ?></p>
                        <div class="ml-2 flex-shrink-0 flex">
                            <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                <?php echo $a['sub_count']; ?> Submissions
                            </p>
                            <?php 
                                $isClosed = strtotime($a['deadline']) < time();
                            ?>
                            <p class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $isClosed ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'; ?>">
                                <?php echo $isClosed ? 'Closed' : 'Open'; ?>
                            </p>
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
            </li>
        <?php endforeach; ?>
        <?php if (empty($assignments)): ?>
            <li class="px-4 py-4 sm:px-6 text-sm text-gray-500">No assignments found.</li>
        <?php endif; ?>
    </ul>
</div>

<?php include '../includes/footer.php'; ?>
