
<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/services-data.php';

function sp_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function sp_data_dir() {
    $dir = __DIR__ . '/data';

    if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
        return false;
    }

    return $dir;
}

function sp_read_json($name) {
    $dir = sp_data_dir();

    if (!$dir) {
        return [];
    }

    $path = $dir . '/' . basename($name);

    if (!is_file($path)) {
        return [];
    }

    $data = json_decode((string)file_get_contents($path), true);

    return is_array($data) ? $data : [];
}

function sp_write_json($name, $data) {
    $dir = sp_data_dir();

    if (!$dir) {
        return false;
    }

    $path = $dir . '/' . basename($name);
    $fp = fopen($path, 'c+');

    if (!$fp) {
        return false;
    }

    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }

    ftruncate($fp, 0);
    rewind($fp);

    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    $ok = $json !== false && fwrite($fp, $json) !== false;

    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $ok;
}

function sp_current_user() {
    $user = $_SESSION['sp_user'] ?? null;

    // Support existing customer login sessions.
    if (
        !$user &&
        !empty($_SESSION['user_id']) &&
        !empty($_SESSION['email']) &&
        ($_SESSION['role'] ?? '') === 'customer'
    ) {
        $first = (string)($_SESSION['first_name'] ?? '');
        $last = (string)($_SESSION['last_name'] ?? '');

        $user = [
            'id' => $_SESSION['user_id'],
            'first_name' => $first,
            'last_name' => $last,
            'name' => trim($first . ' ' . $last),
            'email' => (string)$_SESSION['email'],
            'role' => 'customer',
            'phone' => ''
        ];

        $_SESSION['sp_user'] = $user;
    }

    if (
        !$user ||
        empty($user['email']) ||
        (($user['role'] ?? 'customer') !== 'customer')
    ) {
        return null;
    }

    $profiles = sp_read_json('profiles.json');
    $extra = $profiles[strtolower((string)$user['email'])] ?? [];

    $user['phone'] = (string)(
        $extra['phone'] ?? ($user['phone'] ?? '')
    );

    if (empty($user['name'])) {
        $user['name'] = trim(
            ($user['first_name'] ?? '') . ' ' .
            ($user['last_name'] ?? '')
        );
    }

    $_SESSION['sp_user'] = $user;

    return $user;
}

function sp_require_login() {
    if (!sp_current_user()) {
        header('Location: login.php?next=dashboard');
        exit;
    }
}

function sp_update_profile($name, $phone) {
    $user = sp_current_user();

    if (!$user) {
        error_log('Profile update failed: No logged-in customer.');
        return false;
    }

    $name = trim($name);
    $phone = trim($phone);

    $parts = preg_split('/\s+/', $name, 2);

    $first = $parts[0] ?? '';
    $last = $parts[1] ?? '';

    if ($first === '') {
        error_log('Profile update failed: Name is empty.');
        return false;
    }

    global $conn;

    require_once __DIR__ . '/config.php';

    $userId = $user['id'] ?? ($_SESSION['user_id'] ?? null);

    if ($userId === null) {
        error_log('Profile update failed: Customer ID is missing.');
        return false;
    }

    $stmt = $conn->prepare(
        "UPDATE user_info
         SET first_name = ?, last_name = ?
         WHERE user_id = ? AND role = 'customer'"
    );

    if (!$stmt) {
        error_log('Profile update preparation failed: ' . $conn->error);
        return false;
    }

    $stmt->bind_param('ssi', $first, $last, $userId);

    $ok = $stmt->execute();

    if (!$ok) {
        error_log('Profile update failed: ' . $stmt->error);
        $stmt->close();
        return false;
    }

    $stmt->close();

    // Save the phone number in profiles.json.
    $profiles = sp_read_json('profiles.json');
    $key = strtolower((string)$user['email']);

    $profiles[$key] = [
        'phone' => $phone,
        'updated_at' => date('c')
    ];

    if (!sp_write_json('profiles.json', $profiles)) {
        error_log('Profile update failed: Could not save profiles.json.');
        return false;
    }

    // Update session information.
    $_SESSION['first_name'] = $first;
    $_SESSION['last_name'] = $last;

    $_SESSION['sp_user']['first_name'] = $first;
    $_SESSION['sp_user']['last_name'] = $last;
    $_SESSION['sp_user']['name'] = trim($first . ' ' . $last);
    $_SESSION['sp_user']['phone'] = $phone;

    return true;
}

/*
 * Retrieve the logged-in customer's appointments from MySQL.
 */
function sp_user_bookings() {
    $user = sp_current_user();

    if (!$user) {
        return [];
    }

    global $conn;

    require_once __DIR__ . '/config.php';

    $email = (string)$user['email'];

    $stmt = $conn->prepare(
        'SELECT
            a.appointment_id,
            a.service_id,
            a.service_name,
            a.price,
            a.appointment_date,
            a.appointment_time,
            a.notes,
            a.status,
            a.created_at
         FROM appointments a
         INNER JOIN user_info u ON u.user_id = a.user_id
         WHERE u.email = ?
         ORDER BY a.created_at DESC'
    );

    if (!$stmt) {
        error_log(
            'Booking retrieval preparation failed: ' . $conn->error
        );
        return [];
    }

    $stmt->bind_param('s', $email);

    if (!$stmt->execute()) {
        error_log('Booking retrieval failed: ' . $stmt->error);
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();
    $bookings = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $bookings[] = [
                'id' => 'SP-' . $row['appointment_id'],
                'service_id' => $row['service_id'],
                'service_name' => $row['service_name'],
                'price' => $row['price'],
                'date' => $row['appointment_date'],
                'time' => $row['appointment_time'],
                'notes' => $row['notes'] ?? '',
                'status' => $row['status'],
                'created_at' => $row['created_at']
            ];
        }
    }

    $stmt->close();

    return $bookings;
}

/*
 * Save a new appointment directly to MySQL.
 */
function sp_save_booking($booking) {
    $user = sp_current_user();

    if (!$user) {
        error_log('Booking failed: No logged-in customer.');
        return false;
    }

    global $conn;

    require_once __DIR__ . '/config.php';

    $email = (string)$user['email'];

    // Find the customer's database ID.
    $stmt = $conn->prepare(
        "SELECT user_id
         FROM user_info
         WHERE email = ? AND role = 'customer'
         LIMIT 1"
    );

    if (!$stmt) {
        error_log(
            'Customer lookup preparation failed: ' . $conn->error
        );
        return false;
    }

    $stmt->bind_param('s', $email);

    if (!$stmt->execute()) {
        error_log('Customer lookup failed: ' . $stmt->error);
        $stmt->close();
        return false;
    }

    $stmt->bind_result($userId);
    $found = $stmt->fetch();

    $stmt->close();

    if (!$found) {
        error_log('Booking failed: Customer account was not found.');
        return false;
    }

    // Collect appointment details.
    $serviceId = (string)($booking['service_id'] ?? '');
    $serviceName = (string)($booking['service_name'] ?? '');
    $price = (string)($booking['price'] ?? '');
    $date = (string)($booking['date'] ?? '');
    $time = (string)($booking['time'] ?? '');
    $notes = (string)($booking['notes'] ?? '');
    $status = 'Pending';

    // Insert the appointment into the shared appointments table.
    $stmt = $conn->prepare(
        'INSERT INTO appointments (
            user_id,
            service_id,
            service_name,
            price,
            appointment_date,
            appointment_time,
            notes,
            status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );

    if (!$stmt) {
        error_log(
            'Booking insertion preparation failed: ' . $conn->error
        );
        return false;
    }

    $stmt->bind_param(
        'isssssss',
        $userId,
        $serviceId,
        $serviceName,
        $price,
        $date,
        $time,
        $notes,
        $status
    );

    $ok = $stmt->execute();

    if (!$ok) {
        error_log('Booking insertion failed: ' . $stmt->error);
    }

    $stmt->close();

    return $ok;
}

function sp_notice($message, $type = 'success') {
    $_SESSION['sp_flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function sp_take_notice() {
    $notice = $_SESSION['sp_flash'] ?? null;

    unset($_SESSION['sp_flash']);

    return $notice;
}
?>
