<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: admin.php?section=loanApplications'); exit; }

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';
$allowed = ['received','under_review','docs_needed','approved','rejected'];
if ($id <= 0 || !in_array($status, $allowed, true)) { header('Location: admin.php?section=loanApplications'); exit; }

$stmt = $conn->prepare("UPDATE loan_applications SET status = ? WHERE id = ? LIMIT 1");
$stmt->bind_param('si', $status, $id);
$stmt->execute();
$stmt->close();

header('Location: admin.php?section=loanApplications');
exit;

