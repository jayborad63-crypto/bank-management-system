<?php
/**
 * Security Utilities for the Banking Application
 * Provides functions to prevent common web vulnerabilities
 */

class SecurityUtils {
    /**
     * Sanitize user input to prevent XSS
     * 
     * @param string $data The input string to be sanitized
     * @param bool $allowHtml Whether to allow HTML (false by default for security)
     * @return string Sanitized string
     */
    public static function sanitizeInput($data, $allowHtml = false) {
        if (is_array($data)) {
            return array_map([__CLASS__, 'sanitizeInput'], $data);
        }
        
        $data = trim($data);
        
        if (!$allowHtml) {
            $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        
        // Additional security measures
        $data = stripslashes($data);
        $data = strip_tags($data);
        
        return $data;
    }
    
    /**
     * Generate a CSRF token and store it in the session
     * 
     * @return string The generated CSRF token
     */
    public static function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Validate a CSRF token
     * 
     * @param string $token The token to validate
     * @return bool True if valid, false otherwise
     */
    public static function validateCsrfToken($token) {
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Validate email address
     * 
     * @param string $email Email address to validate
     * @return bool True if valid, false otherwise
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validate phone number (Indian format)
     * 
     * @param string $phone Phone number to validate
     * @return bool True if valid, false otherwise
     */
    public static function validatePhone($phone) {
        return preg_match('/^[6-9]\d{9}$/', $phone) === 1;
    }
    
    /**
     * Validate Aadhaar number (12 digits)
     * 
     * @param string $aadhaar Aadhaar number to validate
     * @return bool True if valid, false otherwise
     */
    public static function validateAadhaar($aadhaar) {
        return preg_match('/^\d{12}$/', $aadhaar) === 1;
    }
    
    /**
     * Validate PAN number (Indian format)
     * 
     * @param string $pan PAN number to validate
     * @return bool True if valid, false otherwise
     */
    public static function validatePan($pan) {
        return preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $pan) === 1;
    }
    
    /**
     * Log security-related events
     * 
     * @param PDO $pdo PDO database connection
     * @param int|null $userId User ID (if available)
     * @param string $action Action being performed
     * @param string $details Additional details
     * @return bool True on success, false on failure
     */
    public static function logSecurityEvent($pdo, $userId, $action, $details = '') {
        try {
            $ip = self::getClientIp();
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
            
            $stmt = $pdo->prepare("
                INSERT INTO security_logs (user_id, ip_address, user_agent, action, details)
                VALUES (:user_id, :ip_address, :user_agent, :action, :details)
            ")->execute([
                ':user_id' => $userId,
                ':ip_address' => $ip,
                ':user_agent' => $userAgent,
                ':action' => $action,
                ':details' => $details
            ]);
            
            return true;
        } catch (Exception $e) {
            // Log to error log if database logging fails
            error_log("Failed to log security event: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get client IP address
     * 
     * @return string Client IP address
     */
    public static function getClientIp() {
        $ipAddress = '';
        
        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ipAddress = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipAddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED'])) {
            $ipAddress = $_SERVER['HTTP_X_FORWARDED'];
        } elseif (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ipAddress = $_SERVER['HTTP_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_FORWARDED'])) {
            $ipAddress = $_SERVER['HTTP_FORWARDED'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ipAddress = $_SERVER['REMOTE_ADDR'];
        }
        
        // Handle multiple IPs in X-Forwarded-For
        if (strpos($ipAddress, ',') !== false) {
            $ipAddress = trim(explode(',', $ipAddress)[0]);
        }
        
        return filter_var($ipAddress, FILTER_VALIDATE_IP) ? $ipAddress : '0.0.0.0';
    }
    
    /**
     * Check if the request is coming from the same origin
     * 
     * @return bool True if same origin, false otherwise
     */
    public static function isSameOrigin() {
        if (!isset($_SERVER['HTTP_ORIGIN']) || !isset($_SERVER['HTTP_HOST'])) {
            return false;
        }
        
        $origin = parse_url($_SERVER['HTTP_ORIGIN'], PHP_URL_HOST);
        $host = $_SERVER['HTTP_HOST'];
        
        // Remove port if present
        $origin = preg_replace('/:\d+$/', '', $origin);
        $host = preg_replace('/:\d+$/', '', $host);
        
        return $origin === $host;
    }
    
    /**
     * Set security headers
     */
    public static function setSecurityHeaders() {
        // Prevent clickjacking
        header('X-Frame-Options: SAMEORIGIN');
        
        // Enable XSS protection
        header('X-XSS-Protection: 1; mode=block');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // Referrer policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Content Security Policy
        $csp = [
            "default-src 'self' https: data: 'unsafe-inline' 'unsafe-eval';",
            "script-src 'self' https: 'unsafe-inline' 'unsafe-eval';",
            "style-src 'self' https: 'unsafe-inline';",
            "img-src 'self' data: https:;",
            "font-src 'self' https: data:;",
            "connect-src 'self' https:;",
            "frame-ancestors 'self';",
            "form-action 'self';",
            "base-uri 'self';"
        ];
        
        header("Content-Security-Policy: " . implode(' ', $csp));
    }
    
    /**
     * Check for brute force attempts
     * 
     * @param PDO $pdo PDO database connection
     * @param string $ip IP address to check
     * @param int $maxAttempts Maximum allowed attempts
     * @param int $timeWindow Time window in minutes
     * @return array [is_blocked => bool, attempts_remaining => int]
     */
    public static function checkBruteForce($pdo, $ip, $maxAttempts = 5, $timeWindow = 15) {
        try {
            // Clean up old attempts
            $pdo->prepare("
                DELETE FROM login_attempts 
                WHERE attempt_time < DATE_SUB(NOW(), INTERVAL ? MINUTE)
            ")->execute([$timeWindow]);
            
            // Count recent attempts
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as attempt_count 
                FROM login_attempts 
                WHERE ip_address = ? 
                AND attempt_time > DATE_SUB(NOW(), INTERVAL ? MINUTE)
            ");
            $stmt->execute([$ip, $timeWindow]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $attempts = (int)$result['attempt_count'];
            $isBlocked = $attempts >= $maxAttempts;
            $attemptsRemaining = max(0, $maxAttempts - $attempts);
            
            return [
                'is_blocked' => $isBlocked,
                'attempts_remaining' => $attemptsRemaining,
                'attempts' => $attempts
            ];
        } catch (Exception $e) {
            error_log("Brute force check failed: " . $e->getMessage());
            return ['is_blocked' => false, 'attempts_remaining' => $maxAttempts, 'attempts' => 0];
        }
    }
    
    /**
     * Record a login attempt
     * 
     * @param PDO $pdo PDO database connection
     * @param string $ip IP address
     * @param bool $success Whether the login was successful
     * @param string|null $username Username (optional)
     * @return bool True on success, false on failure
     */
    public static function recordLoginAttempt($pdo, $ip, $success, $username = null) {
        try {
            $pdo->prepare("
                INSERT INTO login_attempts (ip_address, username, success, attempt_time)
                VALUES (?, ?, ?, NOW())
            ")->execute([$ip, $username, $success ? 1 : 0]);
            
            return true;
        } catch (Exception $e) {
            error_log("Failed to record login attempt: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate a secure password hash
     * 
     * @param string $password The password to hash
     * @return string The hashed password
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    
    /**
     * Verify a password against a hash
     * 
     * @param string $password The password to verify
     * @param string $hash The hash to verify against
     * @return bool True if the password matches, false otherwise
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Generate a secure random token
     * 
     * @param int $length Length of the token in bytes
     * @return string The generated token
     */
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Generate a secure random string
     * 
     * @param int $length Length of the string
     * @return string The generated string
     */
    public static function randomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, strlen($characters) - 1)];
        }
        
        return $randomString;
    }
}
