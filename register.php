<?php
session_start();
require_once 'db.php';
require_once 'security_utils.php';

// Set security headers
SecurityUtils::setSecurityHeaders();

// Initialize response array
$response = ['success' => false, 'message' => '', 'errors' => []];

try {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !SecurityUtils::validateCsrfToken($_POST['csrf_token'])) {
        throw new Exception('Invalid CSRF token');
    }

    // Validate input
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        throw new Exception('All fields are required');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Please enter a valid email address');
    }

    if (strlen($password) < 8) {
        throw new Exception('Password must be at least 8 characters long');
    }

    if ($password !== $confirmPassword) {
        throw new Exception('Passwords do not match');
    }

    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
    $stmt->execute([$username, $email]);
    
    if ($stmt->rowCount() > 0) {
        throw new Exception('Username or email already exists');
    }

    // Generate verification token
    $verificationToken = bin2hex(random_bytes(32));
    $hashedPassword = SecurityUtils::hashPassword($password);
    $ipAddress = SecurityUtils::getClientIp();
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

    // Start transaction
    $pdo->beginTransaction();

    try {
        // Insert user
        $stmt = $pdo->prepare("
            INSERT INTO users (
                username, email, password, first_name, last_name, phone, 
                verification_token, last_login, created_at, updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), NOW())
        ");
        
        $stmt->execute([
            $username,
            $email,
            $hashedPassword,
            $firstName ?: null,
            $lastName ?: null,
            $phone ?: null,
            $verificationToken
        ]);

        $userId = $pdo->lastInsertId();

        // Log the registration
        SecurityUtils::logSecurityEvent($pdo, $userId, 'user_registered', json_encode([
            'ip' => $ipAddress,
            'user_agent' => $userAgent
        ]));

        // Send verification email (in a real application)
        // $this->sendVerificationEmail($email, $verificationToken);

        $pdo->commit();

        // Set success response
        $response = [
            'success' => true,
            'message' => 'Registration successful! Please check your email to verify your account.',
            'redirect' => 'login.php?registered=1'
        ];

    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }

} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => $e->getMessage(),
        'errors' => [$e->getMessage()]
    ];
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
