<?php
// teacher/grade_submission.php
require_once '../includes/auth_check.php';
requireTeacher();
require_once '../config/db.php';

$submission_id = (int)($_GET['id'] ?? 0);

// Fetch submission and assignment details, ensuring this teacher owns it
$query = "
    SELECT s.*, a.title, u.username, g.grade, g.feedback, g.id as grade_id
    FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    JOIN users u ON s.student_id = u.id
    LEFT JOIN grades g ON s.id = g.submission_id
    WHERE s.id = ? AND a.teacher_id = ?
";
$stmt = $pdo->prepare($query);
$stmt->execute([$submission_id, $_SESSION['user_id']]);
$sub = $stmt->fetch();

if (!$sub) {
    die("Submission not found or access denied.");
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade = trim($_POST['grade'] ?? '');
    $feedback = trim($_POST['feedback'] ?? '');

    if (empty($grade)) {
        $error = "Grade is required.";
    } else {
        if ($sub['grade_id']) {
            // Update existing grade
            $update = $pdo->prepare("UPDATE grades SET grade = ?, feedback = ?, graded_at = NOW() WHERE id = ?");
            if ($update->execute([$grade, $feedback, $sub['grade_id']])) {
                $message = "Grade updated successfully.";
                // refresh data
                $sub['grade'] = $grade;
                $sub['feedback'] = $feedback;
            } else {
                $error = "Failed to update grade.";
            }
        } else {
            // Insert new grade
            $insert = $pdo->prepare("INSERT INTO grades (submission_id, teacher_id, grade, feedback) VALUES (?, ?, ?, ?)");
            if ($insert->execute([$submission_id, $_SESSION['user_id'], $grade, $feedback])) {
                $message = "Grade assigned successfully.";
                $sub['grade_id'] = $pdo->lastInsertId();
                $sub['grade'] = $grade;
                $sub['feedback'] = $feedback;
            } else {
                $error = "Failed to assign grade.";
            }
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="max-w-3xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Grade Submission</h1>
            <p class="mt-2 text-sm text-gray-600">Student: <strong><?php echo htmlspecialchars($sub['username']); ?></strong> | Assignment: <strong><?php echo htmlspecialchars($sub['title']); ?></strong></p>
        </div>
        <a href="view_submissions.php?id=<?php echo $sub['assignment_id']; ?>" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">&larr; Back to Submissions</a>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo htmlspecialchars($message); ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6 mb-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Submission Details</h3>
        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-gray-500">Submitted On</dt>
                <dd class="mt-1 text-sm text-gray-900"><?php echo date('M j, Y, h:i A', strtotime($sub['submitted_at'])); ?></dd>
            </div>
            <div class="sm:col-span-1">
                <dt class="text-sm font-medium text-gray-500">File Attachment</dt>
                <dd class="mt-1 text-sm text-indigo-600">
                    <a href="/student_assignment_portal/<?php echo htmlspecialchars($sub['file_path']); ?>" target="_blank" class="hover:underline flex items-center">
                        <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-indigo-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a3 3 0 00-3 3v4a5 5 0 0010 0V7a1 1 0 112 0v4a7 7 0 11-14 0V7a5 5 0 0110 0v4a3 3 0 11-6 0V7a1 1 0 012 0v4a1 1 0 102 0V7a3 3 0 00-3-3z" clip-rule="evenodd" />
                        </svg>
                        Download Submission
                    </a>
                </dd>
            </div>
        </dl>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
        <form method="POST" class="space-y-6">
            <div>
                <label for="grade" class="block text-sm font-medium text-gray-700">Grade / Score</label>
                <input type="text" name="grade" id="grade" value="<?php echo htmlspecialchars($sub['grade'] ?? ''); ?>" placeholder="e.g. A, 95/100, Pass" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border" required>
            </div>

            <div>
                <label for="feedback" class="block text-sm font-medium text-gray-700">Feedback (Optional)</label>
                <textarea name="feedback" id="feedback" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border"><?php echo htmlspecialchars($sub['feedback'] ?? ''); ?></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <?php echo $sub['grade_id'] ? 'Update Grade' : 'Save Grade'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
