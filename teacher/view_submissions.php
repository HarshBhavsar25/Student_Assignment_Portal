<?php
// teacher/view_submissions.php
require_once '../includes/auth_check.php';
requireTeacher();
require_once '../config/db.php';

$assignment_id = (int)($_GET['id'] ?? 0);

// Verify ownership
$stmt = $pdo->prepare("SELECT * FROM assignments WHERE id = ? AND teacher_id = ?");
$stmt->execute([$assignment_id, $_SESSION['user_id']]);
$assignment = $stmt->fetch();

if (!$assignment) {
    die("Assignment not found or access denied.");
}

// Fetch submissions with grade info
$query = "
    SELECT s.*, u.username, g.grade, g.id as grade_id 
    FROM submissions s 
    JOIN users u ON s.student_id = u.id 
    LEFT JOIN grades g ON s.id = g.submission_id 
    WHERE s.assignment_id = ? 
    ORDER BY s.submitted_at DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$assignment_id]);
$submissions = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Submissions for: <?php echo htmlspecialchars($assignment['title']); ?></h1>
        <p class="mt-2 text-sm text-gray-600">Deadline: <?php echo date('M j, Y, g:i a', strtotime($assignment['deadline'])); ?></p>
    </div>
    <a href="dashboard.php" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">&larr; Back to Dashboard</a>
</div>

<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Submitted At</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">File</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <?php foreach ($submissions as $sub): ?>
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($sub['username']); ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M j, Y, h:i A', strtotime($sub['submitted_at'])); ?></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600">
                    <a href="/student_assignment_portal/<?php echo htmlspecialchars($sub['file_path']); ?>" target="_blank" class="hover:underline">Download</a>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    <?php if ($sub['grade_id']): ?>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Graded: <?php echo htmlspecialchars($sub['grade']); ?></span>
                    <?php else: ?>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <a href="grade_submission.php?id=<?php echo $sub['id']; ?>" class="text-indigo-600 hover:text-indigo-900">
                        <?php echo $sub['grade_id'] ? 'Edit Grade' : 'Grade'; ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($submissions)): ?>
            <tr>
                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No submissions yet.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
