<?php
// student/view_assignment.php
require_once '../includes/auth_check.php';
requireStudent();
require_once '../config/db.php';

$assignment_id = (int)($_GET['id'] ?? 0);
$student_id = $_SESSION['user_id'];

// Get assignment details
$query = "
    SELECT a.*, u.username as teacher_name 
    FROM assignments a
    JOIN users u ON a.teacher_id = u.id
    WHERE a.id = ?
";
$stmt = $pdo->prepare($query);
$stmt->execute([$assignment_id]);
$assignment = $stmt->fetch();

if (!$assignment) {
    die("Assignment not found.");
}

// Get submission details if any
$querySub = "
    SELECT s.*, g.grade, g.feedback 
    FROM submissions s 
    LEFT JOIN grades g ON s.id = g.submission_id 
    WHERE s.assignment_id = ? AND s.student_id = ?
";
$stmtSub = $pdo->prepare($querySub);
$stmtSub->execute([$assignment_id, $student_id]);
$submission = $stmtSub->fetch();

$isClosed = strtotime($assignment['deadline']) < time();
$message = '';
$error = '';

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isClosed && !$submission) {
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $allowedExtensions = ['pdf', 'doc', 'docx', 'zip'];
        $fileName = $_FILES['file']['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExtensions)) {
            $error = "Invalid file type. Allowed: PDF, DOC, DOCX, ZIP.";
        } else {
            $uploadDir = '../uploads/submissions/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            // Unique file name
            $newFileName = time() . '_' . $student_id . '_' . basename($fileName);
            $targetFile = $uploadDir . $newFileName;
            
            if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
                $filePath = 'uploads/submissions/' . $newFileName;
                
                $insert = $pdo->prepare("INSERT INTO submissions (assignment_id, student_id, file_path) VALUES (?, ?, ?)");
                if ($insert->execute([$assignment_id, $student_id, $filePath])) {
                    $message = "Assignment submitted successfully.";
                    // Refresh submission data
                    $stmtSub->execute([$assignment_id, $student_id]);
                    $submission = $stmtSub->fetch();
                } else {
                    $error = "Database error during submission.";
                }
            } else {
                $error = "File upload failed.";
            }
        }
    } else {
        $error = "Please attach a file.";
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($assignment['title']); ?></h1>
            <p class="mt-2 text-sm text-gray-600">Teacher: <?php echo htmlspecialchars($assignment['teacher_name']); ?></p>
        </div>
        <a href="dashboard.php" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">&larr; Back to Dashboard</a>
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

    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
        <div class="px-4 py-5 sm:px-6 flex justify-between">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Assignment Details</h3>
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $isClosed ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'; ?>">
                <?php echo $isClosed ? 'Closed' : 'Open'; ?>
            </span>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900 whitespace-pre-wrap"><?php echo htmlspecialchars($assignment['description']); ?></dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Deadline</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-bold <?php echo $isClosed ? 'text-red-600' : ''; ?>"><?php echo date('F j, Y, g:i a', strtotime($assignment['deadline'])); ?></dd>
                </div>
                <?php if ($assignment['file_path']): ?>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-gray-500">Reference File</dt>
                    <dd class="mt-1 text-sm text-indigo-600">
                        <a href="/student_assignment_portal/<?php echo htmlspecialchars($assignment['file_path']); ?>" target="_blank" class="hover:underline">Download Material</a>
                    </dd>
                </div>
                <?php endif; ?>
            </dl>
        </div>
    </div>

    <?php if ($submission): ?>
        <div class="bg-green-50 shadow overflow-hidden sm:rounded-lg mb-6 border border-green-200">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-green-900">Your Submission</h3>
            </div>
            <div class="border-t border-green-200 px-4 py-5 sm:px-6">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-green-800">Submitted On</dt>
                        <dd class="mt-1 text-sm text-green-900"><?php echo date('M j, Y, g:i a', strtotime($submission['submitted_at'])); ?></dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-green-800">Uploaded File</dt>
                        <dd class="mt-1 text-sm text-green-900">
                            <a href="/student_assignment_portal/<?php echo htmlspecialchars($submission['file_path']); ?>" target="_blank" class="text-indigo-600 hover:underline">View File</a>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <?php if ($submission['grade']): ?>
            <div class="bg-blue-50 shadow overflow-hidden sm:rounded-lg border border-blue-200">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-blue-900">Grade & Feedback</h3>
                </div>
                <div class="border-t border-blue-200 px-4 py-5 sm:px-6">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="text-lg font-bold text-blue-800 flex items-center">
                                Grade: <span class="ml-2 bg-blue-600 text-white py-1 px-3 rounded-md"><?php echo htmlspecialchars($submission['grade']); ?></span>
                            </dt>
                        </div>
                        <?php if ($submission['feedback']): ?>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-blue-800">Teacher's Feedback</dt>
                            <dd class="mt-1 text-sm text-blue-900 whitespace-pre-wrap border bg-white p-4 rounded"><?php echo htmlspecialchars($submission['feedback']); ?></dd>
                        </div>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>
        <?php endif; ?>

    <?php elseif (!$isClosed): ?>
        <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Submit Assignment</h3>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label for="file" class="block text-sm font-medium text-gray-700">Upload your work (PDF, DOC, DOCX, ZIP)</label>
                    <input type="file" name="file" id="file" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 p-2 border">
                </div>
                <button type="submit" class="flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Submit Assignment
                </button>
            </form>
        </div>
    <?php else: ?>
        <div class="bg-red-50 p-4 rounded-md border border-red-200">
            <p class="text-red-700 font-medium text-center">The deadline for this assignment has passed. Submissions are closed.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
