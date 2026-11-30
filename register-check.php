
<?php
error_reporting(0);

echo "Checkpoint 1: PHP is running.<br>";

try {
    require_once __DIR__ . '/config.php';
    echo "Checkpoint 2: Database connection loaded.<br>";
} catch (Throwable $error) {
    error_log('Registration diagnostic: ' . $error->getMessage());
    echo "Checkpoint 2 failed: Database connection error.<br>";
}

echo "Diagnostic finished.";
?>
