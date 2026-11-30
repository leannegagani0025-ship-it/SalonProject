<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

require_once __DIR__ . '/config.php';

echo '<h2>Salon Database Table Check</h2>';

$tables = ['user_info', 'appointments'];

foreach ($tables as $table) {
    echo '<hr><h3>Table: ' .
        htmlspecialchars($table, ENT_QUOTES, 'UTF-8') . '</h3>';

    $safeTable = $conn->real_escape_string($table);

    $result = $conn->query(
        "SHOW COLUMNS FROM `$safeTable`"
    );

    if (!$result) {
        echo '<p>ERROR: ' .
            htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8') .
            '</p>';
        continue;
    }

    echo '<ul>';

    while ($column = $result->fetch_assoc()) {
        echo '<li>' .
            htmlspecialchars($column['Field'], ENT_QUOTES, 'UTF-8') .
            ' — ' .
            htmlspecialchars($column['Type'], ENT_QUOTES, 'UTF-8') .
            '</li>';
    }

    echo '</ul>';
    $result->free();
}

$conn->close();
?>