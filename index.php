<?php
// index.php
session_start();

if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['user_role'] ?? '';
    if ($role === 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($role === 'teacher') {
        header("Location: teacher/dashboard.php");
    } elseif ($role === 'student') {
        header("Location: student/dashboard.php");
    } else {
        header("Location: auth/login.php");
    }
} else {
    header("Location: auth/login.php");
}
exit;
?>
