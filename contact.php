<?php
include 'db.php'; // DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("
        INSERT INTO contacts (first_name, last_name, email, subject, message)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssss", $first_name, $last_name, $email, $subject, $message);

    if ($stmt->execute()) {
        header("Location: phph.php?success=1");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
