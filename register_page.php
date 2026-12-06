<?php
require_once 'db.php';
require_once 'auth_forms.php';

$pageTitle = 'Create an Account';

// Include header
include 'header.php';

// Initialize AuthForms
$authForms = new AuthForms($pdo);

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Form submission is handled by AJAX in auth_forms.php
}

// Render the registration form
$authForms->renderRegistrationForm($errors);

// Include footer
include 'footer.php';
?>
