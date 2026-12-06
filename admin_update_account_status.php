<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: admin.php?section=accountApplications');
	exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';
$allowed = ['received','under_review','approved','rejected'];
if (!$id || !in_array($status, $allowed, true)) {
	header('Location: admin.php?section=accountApplications');
	exit;
}

$stmt = $conn->prepare("UPDATE account_applications SET status=? WHERE id=?");
if (!$stmt) { die('Prepare failed: '.$conn->error); }
$stmt->bind_param('si', $status, $id);
$stmt->execute();
$stmt->close();

header('Location: admin.php?section=accountApplications');
exit;