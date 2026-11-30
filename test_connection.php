
<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

echo '<h2>PHP is running</h2>';

try {
    require_once __DIR__ . '/config.php';

    echo '<p>config.php loaded successfully.</p>';

    if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
        echo '<p>Database connection successful.</p>';

        $result = $conn->query('SELECT DATABASE() AS db_name');

        if ($result) {
            $row = $result->fetch_assoc();
            echo '<p>Connected database: ' .
                htmlspecialchars($row['db_name'] ?? '', ENT_QUOTES, 'UTF-8') .
                '</p>';
            $result->free();
        } else {
            echo '<p>Database query failed: ' .
                htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8') .
                '</p>';
        }
    } else {
        echo '<p>The database connection was not created.</p>';
    }
} catch (Throwable $e) {
    error_log('Connection test error: ' . $e->getMessage());

    echo '<p>PHP error: ' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') .
        '</p>';
}
?>
