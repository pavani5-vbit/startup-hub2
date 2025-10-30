<?php
// Database Configuration Reset Script
// This will reset the database configuration to XAMPP defaults

// Delete the installed marker to allow reinstallation
if (file_exists('config/installed.txt')) {
    unlink('config/installed.txt');
    echo "Removed installation marker.<br>";
}

// Reset database configuration to XAMPP defaults
$configContent = '<?php
// Database configuration
define(\'DB_HOST\', \'localhost\');
define(\'DB_NAME\', \'startup_hub\');
define(\'DB_USER\', \'root\');
define(\'DB_PASS\', \'\');

class Database {
    private $connection;
    
    public function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function query($sql, $params = []) {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }
    
    public function fetchOne($sql, $params = []) {
        return $this->query($sql, $params)->fetch();
    }
    
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
}
?>';

// Write the configuration file
file_put_contents('config/database.php', $configContent);
echo "Database configuration reset to XAMPP defaults.<br>";

// Test the connection
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "✅ MySQL connection successful with root user.<br>";
} catch (PDOException $e) {
    echo "❌ MySQL connection failed: " . $e->getMessage() . "<br>";
    echo "Please check that XAMPP MySQL is running.<br>";
}

echo "<br><strong>Next Steps:</strong><br>";
echo "1. Make sure XAMPP MySQL is running<br>";
echo "2. Go to: <a href='install.php'>install.php</a> to run the installation<br>";
echo "3. Or manually create database 'startup_hub' in phpMyAdmin<br>";
?>
