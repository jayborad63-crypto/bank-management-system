<?php
include 'db.php';

header('Content-Type: application/json');

$period = $_GET['period'] ?? 'today';
$response = [];

try {
    // Get current date/time
    $now = new DateTime();
    
    switch ($period) {
        case 'today':
            $startDate = $now->format('Y-m-d');
            $endDate = $now->format('Y-m-d');
            break;
        case 'week':
            $startDate = $now->format('Y-m-d', strtotime('monday this week'));
            $endDate = $now->format('Y-m-d', strtotime('sunday this week'));
            break;
        case 'month':
            $startDate = $now->format('Y-m-01');
            $endDate = $now->format('Y-m-t');
            break;
        case 'year':
            $startDate = $now->format('Y-01-01');
            $endDate = $now->format('Y-12-31');
            break;
        default:
            $startDate = $now->format('Y-m-d');
            $endDate = $now->format('Y-m-d');
    }
    
    // Account Applications count
    $accQuery = "SELECT COUNT(*) as count FROM account_applications WHERE DATE(created_at) BETWEEN ? AND ?";
    $accStmt = $conn->prepare($accQuery);
    $accStmt->bind_param('ss', $startDate, $endDate);
    $accStmt->execute();
    $accResult = $accStmt->get_result();
    $response['account'] = $accResult->fetch_assoc()['count'] ?? 0;
    
    // Card Applications count
    $cardQuery = "SELECT COUNT(*) as count FROM card_applications WHERE DATE(created_at) BETWEEN ? AND ?";
    $cardStmt = $conn->prepare($cardQuery);
    $cardStmt->bind_param('ss', $startDate, $endDate);
    $cardStmt->execute();
    $cardResult = $cardStmt->get_result();
    $response['card'] = $cardResult->fetch_assoc()['count'] ?? 0;
    
    // Login Records count
    $loginQuery = "SELECT COUNT(*) as count FROM logins WHERE DATE(login_time) BETWEEN ? AND ?";
    $loginStmt = $conn->prepare($loginQuery);
    $loginStmt->bind_param('ss', $startDate, $endDate);
    $loginStmt->execute();
    $loginResult = $loginStmt->get_result();
    $response['login'] = $loginResult->fetch_assoc()['count'] ?? 0;
    
    // User Registrations count
    $regQuery = "SELECT COUNT(*) as count FROM users WHERE DATE(created_at) BETWEEN ? AND ?";
    $regStmt = $conn->prepare($regQuery);
    $regStmt->bind_param('ss', $startDate, $endDate);
    $regStmt->execute();
    $regResult = $regStmt->get_result();
    $response['registration'] = $regResult->fetch_assoc()['count'] ?? 0;
    
    // Close statements
    $accStmt->close();
    $cardStmt->close();
    $loginStmt->close();
    $regStmt->close();
    
} catch (Exception $e) {
    $response = [
        'error' => 'Database error: ' . $e->getMessage(),
        'account' => 0,
        'card' => 0,
        'login' => 0,
        'registration' => 0
    ];
}

echo json_encode($response);
?>
