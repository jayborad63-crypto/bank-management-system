<?php
include 'db.php';

echo "<h2>Database Debug Info</h2>";

// Check connection
if ($conn) {
    echo "<p style='color:green;'>✓ Database connected</p>";
} else {
    echo "<p style='color:red;'>✗ Database connection failed</p>";
    exit;
}

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'account_applications'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    echo "<p style='color:green;'>✓ account_applications table exists</p>";
    
    // Count records
    $count = $conn->query("SELECT COUNT(*) as total FROM account_applications");
    if ($count) {
        $row = $count->fetch_assoc();
        echo "<p style='color:green;'>✓ Table has " . $row['total'] . " records</p>";
        
        // Show sample data
        $sample = $conn->query("SELECT * FROM account_applications ORDER BY id DESC LIMIT 3");
        if ($sample && $sample->num_rows > 0) {
            echo "<h3>Sample Records:</h3>";
            echo "<table border='1' style='border-collapse:collapse;'>";
            echo "<tr><th>ID</th><th>Application ID</th><th>Name</th><th>Email</th><th>Status</th></tr>";
            while ($row = $sample->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['application_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    }
} else {
    echo "<p style='color:red;'>✗ account_applications table does not exist</p>";
    
    // Show all tables
    echo "<h3>Available tables:</h3>";
    $tables = $conn->query("SHOW TABLES");
    if ($tables) {
        echo "<ul>";
        while ($table = $tables->fetch_array()) {
            echo "<li>" . $table[0] . "</li>";
        }
        echo "</ul>";
    }
}

$conn->close();
?>
