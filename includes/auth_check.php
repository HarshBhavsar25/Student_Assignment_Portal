<?php
// includes/auth_check.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Ensures a user is logged in
 */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /student_assignment_portal/auth/login.php");
        exit;
    }
}

/**
 * Ensures user is an Admin
 */
function requireAdmin() {
    requireLogin();
    if ($_SESSION['user_role'] !== 'admin') {
        die("Access Denied: You must be an Administrator to view this page.");
    }
}

/**
 * Ensures user is a Teacher
 */
function requireTeacher() {
    requireLogin();
    if ($_SESSION['user_role'] !== 'teacher') {
        die("Access Denied: You must be a Teacher to view this page.");
    }
}

/**
 * Ensures user is a Student
 */
function requireStudent() {
    requireLogin();
    if ($_SESSION['user_role'] !== 'student') {
        die("Access Denied: You must be a Student to view this page.");
    }
}
?>
