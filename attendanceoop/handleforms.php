<?php
session_start();

require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Course.php';
require_once __DIR__ . '/classes/Attendance.php';
require_once __DIR__ . '/classes/config.php';

function redirect(string $path): void {
    header('Location: ' . $path);
    exit();
}

function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function post(string $key, $default = null) { return $_POST[$key] ?? $default; }

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        if (!isPost()) { redirect('register.php'); }
        $user = new User();
        $fullName = trim(post('name'));
        $email = trim(post('email'));
        $username = trim(post('username'));
        $password = (string)post('pswd');
        $role = strtolower(trim((string)post('role', post('dropdown', 'student'))));
        $courseId = post('course_id');
        $year = post('year');
        $ok = $user->createUser($fullName, $email, $username, $password, $role, $courseId ? (int)$courseId : null, $year ?: null);
        redirect('login.php');
        break;

    case 'login':
        if (!isPost()) { redirect('login.php'); }
        $auth = new Auth();
        $ok = $auth->login((string)post('username'), (string)post('pswd'));
        if (!$ok) { redirect('login.php'); }
        if ($_SESSION['role'] === 'admin') { redirect('admin_dashboard.php'); }
        redirect('student_dashboard.php');
        break;

    case 'logout':
        $auth = new Auth();
        $auth->logout();
        redirect('login.php');
        break;

    case 'add_course':
        if (!isPost()) { redirect('admin_dashboard.php'); }
        if (($_SESSION['role'] ?? '') !== 'admin') { redirect('login.php'); }
        $course = new Course();
        $course->addCourse(trim((string)post('code')), trim((string)post('name')));
        redirect('admin_dashboard.php');
        break;

    case 'edit_course':
        if (!isPost()) { redirect('admin_dashboard.php'); }
        if (($_SESSION['role'] ?? '') !== 'admin') { redirect('login.php'); }
        $course = new Course();
        $courseId = (int)post('course_id');
        $code = trim((string)post('code'));
        $name = trim((string)post('name'));
        $course->updateCourse($courseId, $code, $name);
        redirect('admin_dashboard.php');
        break;

    case 'check_in':
        if (!isPost()) { redirect('student_dashboard.php'); }
        if (!isset($_SESSION['user_id'])) { redirect('login.php'); }
        $attendance = new Attendance();
        $userModel = new User();
        $currentUser = $userModel->findById((int)$_SESSION['user_id']);
        if (!$currentUser) { redirect('login.php'); }
        $tz = new DateTimeZone(APP_TZ);
        $now = new DateTime('now', $tz);
        $lateThreshold = new DateTime($now->format('Y-m-d') . ' ' . CLASS_START_TIME, $tz);
        $status = (string)post('status', 'Present');
        if (!in_array($status, ['Present','Absent','Excused'], true)) { $status = 'Present'; }
        $isPresent = ($status === 'Present');
        $attendance->checkIn((int)$_SESSION['user_id'], $status, $isPresent);
        redirect('student_dashboard.php');
        break;

    default:
        redirect('index.php');
}


