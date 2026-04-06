<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker') {
    header('Location: /flexhire/auth/login.php'); exit;
}
require_once $_SERVER['DOCUMENT_ROOT'].'/flexhire/config/db.php';

$uid    = $_SESSION['user_id'];
$job_id = (int)($_POST['job_id'] ?? 0);
$letter = trim($_POST['cover_letter'] ?? '');

if ($job_id) {
    // Check not already applied
    $check = $pdo->prepare("SELECT id FROM applications WHERE user_id=? AND job_id=?");
    $check->execute([$uid, $job_id]);
    if (!$check->fetch()) {
        $pdo->prepare("INSERT INTO applications (user_id, job_id, cover_letter) VALUES (?,?,?)")
            ->execute([$uid, $job_id, $letter]);
    }
}
header('Location: /flexhire/jobseeker/dashboard.php');
exit;
