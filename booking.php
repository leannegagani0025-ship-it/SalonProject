```php
<?php
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('display_errors', '0');

register_shutdown_function(function () {
    $error = error_get_last();

    if ($error !== null && in_array(
        $error['type'],
        [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR],
        true
    )) {
        error_log(
            'Booking page fatal error: ' .
            $error['message'] .
            ' in ' . $error['file'] .
            ' on line ' . $error['line']
        );

        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=UTF-8');
        }

        echo '<div style="margin:30px;padding:20px;border:1px solid #d99;border-radius:8px;font-family:Arial,sans-serif;">';
        echo '<h2>Booking page error</h2>';
        echo '<p>The page encountered a server error. No technical details are shown publicly.</p>';
        echo '<p>Please check the hosting PHP error log and share the error message with your developer.</p>';
        echo '</div>';
    }
});

require_once __DIR__ . '/customer_helpers.php';

$user = sp_current_user();

if (!$user) {
    header('Location: login.php?next=dashboard');
    exit;
}

require_once __DIR__ . '/page_helpers.php';

$error = '';

$customerName = (string)($user['name'] ?? '');
$phone = (string)($user['phone'] ?? '');

$serviceId = '';
$date = '';
$time = '';
$notes = '';

$availableTimes = [
    '10:00 AM',
    '11:00 AM',
    '12:00 PM',
    '1:00 PM',
    '2:00 PM',
    '3:00 PM',
    '4:00 PM',
    '5:00 PM'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = trim((string)($_POST['customer_name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $serviceId = trim((string)($_POST['service'] ?? ''));
    $date = trim((string)($_POST['date'] ?? ''));
    $time = trim((string)($_POST['time'] ?? ''));
    $notes = trim((string)($_POST['notes'] ?? ''));

    try {
        $service = salonServiceById($serviceId, $salonServices ?? []);

        $dateObj = DateTime::createFromFormat('!Y-m-d', $date);

        if ($customerName === '') {
            $error = 'Please enter your name.';
        } elseif ($phone === '') {
            $error = 'Please enter your phone number.';
        } elseif (!$service) {
            $error = 'Please choose a valid service.';
        } elseif (
            !$dateObj ||
            $dateObj->format('Y-m-d') !== $date ||
            $date < date('Y-m-d')
        ) {
            $error = 'Please choose a valid appointment date.';
        } elseif (!in_array($time, $availableTimes, true)) {
            $error = 'Please choose an available time.';
        } else {
            // Update customer details. Booking is attempted even
            // if saving the profile details fails.
            try {
                if (!sp_update_profile($customerName, $phone)) {
                    error_log('Booking: Customer profile update returned false.');
                }
            } catch (Throwable $profileError) {
                error_log(
                    'Booking profile error: ' .
                    $profileError->getMessage()
                );
            }

            $ok = sp_save_booking([
                'user_email' => $user['email'] ?? '',
                'customer_name' => $customerName,
                'phone' => $phone,
                'service_id' => $service['id'],
                'service_name' => $service['name'],
                'price' => $service['price'],
                'date' => $date,
                'time' => $time,
                'notes' => $notes,
                'status' => 'Pending',
                'created_at' => date('Y-m-d H:i:s')
            ]);

            if ($ok) {
                sp_notice(
                    'Your appointment request was submitted. ' .
                    'The salon still needs to confirm availability.'
                );

                header('Location: dashboard.php');
                exit;
            }

            $error = 'We could not save your appointment. Please try again later.';
            error_log('Booking: sp_save_booking returned false.');
        }
    } catch (Throwable $e) {
        error_log(
            'Booking submission error: ' .
            get_class($e) . ': ' .
            $e->getMessage() .
            ' in ' . $e->getFile() .
            ' on line ' . $e->getLine()
        );

        $error = 'An error occurred while processing your request. Please try again later.';
    }
}

pageStart('Book an Appointment', '');
?>

<main class="content-page">
    <?php
    pageIntro(
        'SALON PROJECT',
        'Book an Appointment',
        'Choose your service and preferred appointment time.'
    );
    ?>

    <div class="booking-layout">
        <section class="booking-aside">
            <span class="booking-icon">▣</span>
            <h2>Your next salon visit starts here.</h2>
            <p>
                Send an appointment request and check its status
                from your customer dashboard.
            </p>
            <ul>
                <li>Choose from our salon services</li>
                <li>Pick a preferred date and time</li>
                <li>Track your request on your dashboard</li>
            </ul>
        </section>

        <section class="form-card">
            <h2>Appointment details</h2>

            <?php if ($error !== ''): ?>
                <p class="sp-alert error">
                    <?= sp_h($error) ?>
                </p>
            <?php endif; ?>

            <form method="post" action="booking.php">
                <label for="booking-name">Name</label>
                <input
                    id="booking-name"
                    name="customer_name"
                    type="text"
                    value="<?= sp_h($customerName) ?>"
                    maxlength="150"
                    required
                >

                <label for="booking-phone">Phone number</label>
                <input
                    id="booking-phone"
                    name="phone"
                    type="tel"
                    value="<?= sp_h($phone) ?>"
                    maxlength="30"
                    required
                >

                <label for="booking-service">Service</label>
                <select id="booking-service" name="service" required>
                    <option value="">Select a service</option>

                    <?php foreach (($salonServices ?? []) as $svc): ?>
                        <option
                            value="<?= sp_h($svc['id'] ?? '') ?>"
                            <?= $serviceId === (string)($svc['id'] ?? '')
                                ? 'selected'
                                : '' ?>
                        >
                            <?= sp_h(
                                ($svc['name'] ?? 'Service') .
                                ' — ' . ($svc['price'] ?? '')
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="form-row">
                    <div>
                        <label for="booking-date">Preferred date</label>
                        <input
                            id="booking-date"
                            name="date"
                            type="date"
                            min="<?= date('Y-m-d') ?>"
                            value="<?= sp_h($date) ?>"
                            required
                        >
                    </div>

                    <div>
                        <label for="booking-time">Preferred time</label>
                        <select id="booking-time" name="time" required>
                            <option value="">Select time</option>

                            <?php foreach ($availableTimes as $availableTime): ?>
                                <option
                                    value="<?= sp_h($availableTime) ?>"
                                    <?= $time === $availableTime
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= sp_h($availableTime) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <label for="booking-notes">Notes (optional)</label>
                <textarea
                    id="booking-notes"
                    name="notes"
                    rows="3"
                    placeholder="Any preferences or details?"
                ><?= sp_h($notes) ?></textarea>

                <button class="button button-pink" type="submit">
                    Submit Appointment Request
                </button>
            </form>

            <p class="form-note">
                Requests remain pending until the salon confirms availability.
            </p>
        </section>
    </div>
</main>

<?php salonFooter(); ?>
</body>
</html>
```