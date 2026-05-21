<?php
// Enable error reporting for debugging (disable on live production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to generate SQL dump from database
function dumpDatabase($host, $user, $pass, $dbname) {
    // Connect to MySQL
    $mysqli = new mysqli($host, $user, $pass, $dbname);
    
    // Check connection
    if ($mysqli->connect_error) {
        return "Connection failed: " . $mysqli->connect_error;
    }
    
    // Set charset to avoid encoding issues
    $mysqli->set_charset("utf8mb4");
    
    // Start output buffer
    $output = "-- Database dump\n";
    $output .= "-- Host: $host\n";
    $output .= "-- Database: $dbname\n";
    $output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
    $output .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
    $output .= "SET time_zone = '+00:00';\n\n";
    
    // Get all tables
    $tablesResult = $mysqli->query("SHOW TABLES");
    if (!$tablesResult) {
        return "Error fetching tables: " . $mysqli->error;
    }
    
    while ($row = $tablesResult->fetch_row()) {
        $table = $row[0];
        $output .= "-- --------------------------------------------------------\n";
        $output .= "-- Table structure for `$table`\n";
        $output .= "-- --------------------------------------------------------\n";
        
        // Get CREATE TABLE statement
        $createResult = $mysqli->query("SHOW CREATE TABLE `$table`");
        if ($createResult) {
            $createRow = $createResult->fetch_row();
            $output .= $createRow[1] . ";\n\n";
        }
        
        // Fetch data
        $dataResult = $mysqli->query("SELECT * FROM `$table`");
        if ($dataResult && $dataResult->num_rows > 0) {
            $output .= "-- Dumping data for `$table`\n";
            $output .= "INSERT INTO `$table` VALUES ";
            
            $rows = [];
            while ($dataRow = $dataResult->fetch_row()) {
                $escapedValues = array_map(function($value) use ($mysqli) {
                    if ($value === null) return "NULL";
                    return "'" . $mysqli->real_escape_string($value) . "'";
                }, $dataRow);
                $rows[] = "(" . implode(", ", $escapedValues) . ")";
            }
            $output .= implode(",\n", $rows) . ";\n\n";
        }
    }
    
    $mysqli->close();
    return $output;
}

// Handle form submission
$message = '';
$dumpContent = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs (basic)
    $host = trim($_POST['host'] ?? '');
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['password'] ?? '';
    $dbname = trim($_POST['dbname'] ?? '');
    
    // Validate required fields
    if (empty($host) || empty($user) || empty($dbname)) {
        $message = "<div class='error'>Error: Host, Username, and Database name are required.</div>";
    } else {
        $dumpContent = dumpDatabase($host, $user, $pass, $dbname);
        if (strpos($dumpContent, "Connection failed") === 0 || strpos($dumpContent, "Error") === 0) {
            $message = "<div class='error'>$dumpContent</div>";
            $dumpContent = '';
        } else {
            // Provide download link
            $filename = $dbname . "_dump_" . date('Ymd_His') . ".txt";
            header('Content-Type: text/plain');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            echo $dumpContent;
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySQL Database Dumper</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .container { max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="password"] { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Database Dump Tool</h2>
        <p>Enter your MySQL database credentials. The dump will be downloaded as a <strong>.txt</strong> file (SQL format).</p>
        <?php echo $message; ?>
        <form method="post" action="">
            <label>Server (host)</label>
            <input type="text" name="host" placeholder="e.g., localhost or 127.0.0.1" required>

            <label>Username</label>
            <input type="text" name="user" required>

            <label>Password</label>
            <input type="password" name="password">

            <label>Database Name</label>
            <input type="text" name="dbname" required>

            <button type="submit">Generate & Download Dump</button>
        </form>
    </div>
</body>
</html>
