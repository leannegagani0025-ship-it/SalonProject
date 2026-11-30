<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/page_helpers.php';

$errors = [];
$successMessage = '';

$first_name = '';
$last_name = '';
$middle_initial = '';
$email = '';

function registrationEscape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $middle_initial = trim($_POST['middle_initial'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($first_name === '' || $last_name === '') {
        $errors[] = 'Please enter your first and last name.';
    }

    if (
        strlen($first_name) > 100 ||
        strlen($last_name) > 100 ||
        strlen($middle_initial) > 5
    ) {
        $errors[] = 'One or more name fields are too long.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (strlen($email) > 255) {
        $errors[] = 'Your email address is too long.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Your password must be at least 8 characters.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Your passwords do not match.';
    }

    if (empty($errors)) {
        $check = $conn->prepare(
            "SELECT user_id FROM user_info WHERE email = ?"
        );

        if (!$check) {
            error_log('Registration check failed: ' . $conn->error);
            $errors[] = 'Unable to check your email right now. Please try again.';
        } else {
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $errors[] = 'That email address is already registered.';
            }

            $check->close();
        }
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'customer';

        $stmt = $conn->prepare(
            "INSERT INTO user_info
            (first_name, last_name, middle_initial, email, password, role)
            VALUES (?, ?, NULLIF(?, ''), ?, ?, ?)"
        );

        if (!$stmt) {
            error_log('Registration insert preparation failed: ' . $conn->error);
            $errors[] = 'Unable to create your account right now. Please try again.';
        } else {
            $stmt->bind_param(
                "ssssss",
                $first_name,
                $last_name,
                $middle_initial,
                $email,
                $password_hash,
                $role
            );

            if ($stmt->execute()) {
                $successMessage = 'Your account has been created! You can now log in.';

                $first_name = '';
                $last_name = '';
                $middle_initial = '';
                $email = '';
            } else {
                if ($stmt->errno === 1062) {
                    $errors[] = 'That email address is already registered.';
                } else {
                    error_log('Registration failed: ' . $stmt->error);
                    $errors[] = 'We could not create your account. Please try again.';
                }
            }

            $stmt->close();
        }
    }
}

pageStart('Registration', '');
?>

<main class="auth-page">
    <section class="auth-card">

        <a class="auth-mark logo-auth" href="index.php">
            <img src="logo-sp.png" alt="Salon Project SP logo">
        </a>

        <p class="eyebrow">JOIN SALON PROJECT</p>
        <h1>Registration</h1>
        <p class="auth-subtitle">
            Create an account to get started.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="auth-message" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= registrationEscape($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($successMessage !== ''): ?>
            <div class="auth-message" role="status">
                <p><?= registrationEscape($successMessage) ?></p>
                <a href="login.php">Go to Login</a>
            </div>
        <?php else: ?>

        <form method="post" action="">
            <div class="name-fields">
                <div>
                    <label for="reg-first-name">First Name</label>
                    <input
                        id="reg-first-name"
                        name="first_name"
                        type="text"
                        placeholder="e.g., Maria"
                        autocomplete="given-name"
                        maxlength="100"
                        value="<?= registrationEscape($first_name) ?>"
                        required
                    >
                </div>

                <div>
                    <label for="reg-last-name">Last Name</label>
                    <input
                        id="reg-last-name"
                        name="last_name"
                        type="text"
                        placeholder="e.g., Dela Cruz"
                        autocomplete="family-name"
                        maxlength="100"
                        value="<?= registrationEscape($last_name) ?>"
                        required
                    >
                </div>
            </div>

            <label for="reg-middle-initial">Middle Initial (Optional)</label>
            <input
                id="reg-middle-initial"
                name="middle_initial"
                type="text"
                placeholder="e.g., A."
                maxlength="5"
                value="<?= registrationEscape($middle_initial) ?>"
            >

            <label for="reg-email">Email Address</label>
            <input
                id="reg-email"
                name="email"
                type="email"
                placeholder="e.g., maria@email.com"
                autocomplete="email"
                maxlength="255"
                value="<?= registrationEscape($email) ?>"
                required
            >

            <label for="reg-password">Password</label>
            <input
                id="reg-password"
                name="password"
                type="password"
                placeholder="At least 8 characters"
                autocomplete="new-password"
                minlength="8"
                required
            >

            <label for="reg-confirm">Confirm Password</label>
            <input
                id="reg-confirm"
                name="confirm_password"
                type="password"
                placeholder="Re-enter your password"
                autocomplete="new-password"
                minlength="8"
                required
            >

            <button class="button button-pink full-button" type="submit">
                Create Account
            </button>
        </form>

        <?php endif; ?>

        <p class="auth-switch">
            Already have an account?
            <a href="login.php">Log in</a>
        </p>

        <p class="auth-switch">
            <a href="index.php">← Back to Home</a>
        </p>

    </section>
</main>

<?php salonFooter(); ?>
</body>
</html>
```