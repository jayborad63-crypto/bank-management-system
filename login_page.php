<?php
require_once 'db.php';
require_once 'auth_forms.php';

$pageTitle = 'Login to Your Account';

// Include header
include 'header.php';

// Initialize AuthForms
$authForms = new AuthForms($pdo);

// Check for registration success message
$registrationSuccess = isset($_GET['registered']) && $_GET['registered'] == '1';

// Check for logout
$loggedOut = isset($_GET['logout']) && $_GET['logout'] == '1';

// Show success message if just registered
if ($registrationSuccess) {
    echo '<div class="alert alert-success text-center">Registration successful! You can now log in with your credentials.</div>';
}

// Show logout message if just logged out
if ($loggedOut) {
    echo '<div class="alert alert-info text-center">You have been successfully logged out.</div>';
}

// Show error message if any
if (isset($_GET['error'])) {
    $error = urldecode($_GET['error']);
    echo '<div class="alert alert-danger">' . htmlspecialchars($error) . '</div>';
}

// Render the login form
$authForms->renderLoginForm($error ?? '');

// Include footer
include 'footer.php';
?>
