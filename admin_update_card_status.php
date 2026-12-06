<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
	$status = isset($_POST['status']) ? $_POST['status'] : '';
	$allowed = ['received','under_review','approved','rejected'];
	if ($id > 0 && in_array($status, $allowed, true)) {
		$stmt = $conn->prepare("UPDATE card_applications SET status = ? WHERE id = ?");
		$stmt->bind_param('si', $status, $id);
		$stmt->execute();
		$stmt->close();
	}
}
header('Location: admin.php#cardApplications');
exit; 