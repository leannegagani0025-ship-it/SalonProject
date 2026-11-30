<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

echo '<h2>Booking Page Diagnostic</h2>';

try {
    require_once __DIR__ . '/customer_helpers.php';

    echo '<p>STEP 1: customer_helpers.php loaded successfully.</p>';

    if (!function_exists('sp_current_user')) {
        echo '<p>ERROR: sp_current_user() was not found.</p>';
        exit;
    }

    echo '<p>STEP 2: sp_current_user() exists.</p>';

    $user = sp_current_user();

    if (empty($user)) {
        echo '<p>NOTICE: No logged-in customer was detected. Please log in before testing the booking page.</p>';
    } else {
        echo '<p>STEP 3: A logged-in user was detected.</p>';
        echo '<p>User information is intentionally hidden.</p>';
    }

    if (!function_exists('sp_save_booking')) {
        echo '<p>ERROR: sp_save_booking() was not found.</p>';
    } else {
        echo '<p>STEP 4: sp_save_booking() exists.</p>';
    }

    if (!function_exists('sp_update_profile')) {
        echo '<p>ERROR: sp_update_profile() was not found.</p>';
    } else {
        echo '<p>STEP 5: sp_update_profile() exists.</p>';
    }

    echo '<h3>Diagnostic finished.</h3>';

} catch (Throwable $e) {
    echo '<p>DIAGNOSTIC ERROR: ' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') .
        '</p>';

    echo '<p>Error location: ' .
        htmlspecialchars(basename($e->getFile()), ENT_QUOTES, 'UTF-8') .
        ', line ' . (int) $e->getLine() . '</p>';
}
?>