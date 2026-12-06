<?php
session_start();
require_once 'db.php';
require_once 'security_utils.php';

// Set security headers
SecurityUtils::setSecurityHeaders();

// Initialize response array
$response = ['success' => false, 'message' => '', 'redirect' => ''];

try {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !SecurityUtils::validateCsrfToken($_POST['csrf_token'])) {
        throw new Exception('Invalid CSRF token');
    }

    // Get input
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['remember_me']);
    $ipAddress = SecurityUtils::getClientIp();
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

    // Validate input
    if (empty($email) || empty($password)) {
        throw new Exception('Email and password are required');
    }

    // Check for brute force attempts
    $bruteForceCheck = SecurityUtils::checkBruteForce($pdo, $ipAddress, 5, 15);
    if ($bruteForceCheck['is_blocked']) {
        $remainingTime = ceil((strtotime('+15 minutes') - time()) / 60);
        throw new Exception("Too many failed login attempts. Please try again in {$remainingTime} minutes.");
    }

    // Get user by email
    $stmt = $pdo->prepare("
        SELECT id, username, password, is_active, is_verified 
        FROM users 
        WHERE email = ? 
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify user exists and password is correct
    if (!$user || !SecurityUtils::verifyPassword($password, $user['password'])) {
        // Log failed attempt
        SecurityUtils::recordLoginAttempt($pdo, $ipAddress, false, $email);
        
        // Log security event
        SecurityUtils::logSecurityEvent(
            $pdo, 
            $user['id'] ?? null, 
            'login_failed', 
            json_encode([
                'email' => $email,
                'ip' => $ipAddress,
                'user_agent' => $userAgent,
                'reason' => 'invalid_credentials'
            ])
        );

        throw new Exception('Invalid email or password');
    }

    // Check if account is active
    if (!$user['is_active']) {
        throw new Exception('This account has been deactivated. Please contact support.');
    }

    // Check if email is verified
    if (!$user['is_verified']) {
        throw new Exception('Please verify your email address before logging in.');
    }

    // Update last login time
    $updateStmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $updateStmt->execute([$user['id']]);

    // Log successful login
    SecurityUtils::recordLoginAttempt($pdo, $ipAddress, true, $email);
    
    SecurityUtils::logSecurityEvent(
        $pdo, 
        $user['id'], 
        'login_success', 
        json_encode([
            'ip' => $ipAddress,
            'user_agent' => $userAgent
        ])
    );

    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['last_activity'] = time();

    // Set remember me cookie if requested
    if ($rememberMe) {
        $token = bin2hex(random_bytes(32));
        $expires = time() + (30 * 24 * 60 * 60); // 30 days
        
        // Store token in database
        $stmt = $pdo->prepare("
            INSERT INTO user_sessions (user_id, token, expires_at, user_agent, ip_address)
            VALUES (?, ?, FROM_UNIXTIME(?), ?, ?)
        ");
        $stmt->execute([
            $user['id'],
            password_hash($token, PASSWORD_DEFAULT),
            $expires,
            $userAgent,
            $ipAddress
        ]);

        // Set secure cookie
        setcookie(
            'remember_me',
            $user['id'] . ':' . $token,
            [
                'expires' => $expires,
                'path' => '/',
                'domain' => '',
                'secure' => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );
    }

    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);

    $response = [
        'success' => true,
        'message' => 'Login successful',
        'redirect' => 'index.php'
    ];

} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
