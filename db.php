<?php
// Database configuration
$dbConfig = [
    'host' => 'localhost',
    'dbname' => 'bank_website',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_PERSISTENT => false,
    ],
];

// Create PDO instance
try {
    $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);
    
    // Set timezone
    $pdo->exec("SET time_zone = '+00:00'");
    
    // For backward compatibility
    $conn = $pdo;
    
} catch (PDOException $e) {
    // Log the error securely
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Display a generic error message
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        die("Database Connection Error: " . $e->getMessage());
    } else {
        die("A database error occurred. Please try again later.");
    }
}

// Define constants for database tables
define('DB_PREFIX', 'bw_');
define('USERS_TABLE', DB_PREFIX . 'users');
define('USER_DOCUMENTS_TABLE', DB_PREFIX . 'user_documents');
define('LOGIN_ATTEMPTS_TABLE', DB_PREFIX . 'login_attempts');
define('SECURITY_LOGS_TABLE', DB_PREFIX . 'security_logs');

// Function to execute a query with parameters
function db_query($query, $params = []) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage() . "\nQuery: " . $query);
        throw $e;
    }
}

// Function to fetch a single row
function db_fetch($query, $params = []) {
    $stmt = db_query($query, $params);
    return $stmt->fetch();
}

// Function to fetch all rows
function db_fetch_all($query, $params = []) {
    $stmt = db_query($query, $params);
    return $stmt->fetchAll();
}

// Function to get the last insert ID
function db_last_insert_id() {
    global $pdo;
    return $pdo->lastInsertId();
}

// Function to begin a transaction
function db_begin_transaction() {
    global $pdo;
    return $pdo->beginTransaction();
}

// Function to commit a transaction
function db_commit() {
    global $pdo;
    return $pdo->commit();
}

// Function to rollback a transaction
function db_rollback() {
    global $pdo;
    return $pdo->rollBack();
}

// Function to escape a string (use prepared statements instead when possible)
function db_escape($string) {
    global $pdo;
    return $pdo->quote($string);
}

// Close the connection when the script ends
register_shutdown_function(function() {
    global $pdo, $conn;
    $pdo = null;
    $conn = null;
});
?>
