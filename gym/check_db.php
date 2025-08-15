<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once('include/config.php');

echo "<h2>Database Connection Test</h2>";

// Check if connection was successful
if(isset($dbh)) {
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Get list of tables
    $tables = $dbh->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>Database Tables:</h3>";
    if(count($tables) > 0) {
        echo "<ul>";
        foreach($tables as $table) {
            echo "<li>$table";
            
            // Get table structure
            $columns = $dbh->query("DESCRIBE `$table`")->fetchAll(PDO::FETCH_ASSOC);
            
            if(count($columns) > 0) {
                echo "<ul>";
                foreach($columns as $col) {
                    echo "<li>{$col['Field']} ({$col['Type']})";
                    if($col['Key'] == 'PRI') echo " <strong>PRIMARY KEY</strong>";
                    echo "</li>";
                }
                echo "</ul>";
            }
            
            echo "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No tables found in the database.</p>";
    }
    
    // Check if required tables exist
    $required_tables = ['tblbooking', 'tblpackages', 'tblcategory', 'tbluser'];
    $missing_tables = [];
    
    foreach($required_tables as $table) {
        if(!in_array($table, $tables)) {
            $missing_tables[] = $table;
        }
    }
    
    if(count($missing_tables) > 0) {
        echo "<h3 style='color: red;'>Missing Required Tables:</h3>";
        echo "<ul>";
        foreach($missing_tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
        echo "<p>Please import the database schema from the SQL file included in the project.</p>";
    } else {
        echo "<p style='color: green;'>✓ All required tables exist</p>";
    }
    
} else {
    echo "<p style='color: red;'>✗ Database connection failed</p>";
}

// Test query execution
try {
    echo "<h3>Test Query:</h3>";
    $test = $dbh->query("SELECT COUNT(*) as count FROM tbluser")->fetch(PDO::FETCH_ASSOC);
    echo "<p>Number of users in database: " . $test['count'] . "</p>";
} catch(PDOException $e) {
    echo "<p style='color: red;'>Query Error: " . $e->getMessage() . "</p>";
}

// Check session
session_start();
echo "<h3>Session Information:</h3>";
echo "<pre>";
if(isset($_SESSION['uid'])) {
    echo "User ID in session: " . $_SESSION['uid'] . "\n";
} else {
    echo "No user ID found in session. You might need to log in first.\n";
}
echo "</pre>";

// Check if user is logged in for booking history
if(isset($_SESSION['uid']) && !empty($_SESSION['uid'])) {
    $uid = (int)$_SESSION['uid'];
    try {
        $sql = "SELECT COUNT(*) as count FROM tblbooking WHERE userid = ?";
        $stmt = $dbh->prepare($sql);
        $stmt->execute([$uid]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Number of bookings for current user: " . $result['count'] . "</p>";
    } catch(PDOException $e) {
        echo "<p style='color: red;'>Error checking bookings: " . $e->getMessage() . "</p>";
    }
}
?>
