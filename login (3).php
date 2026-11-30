<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

$errorMessage = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errorMessage = 'Please enter your email address and password.';
    } else {
        $stmt = $conn->prepare(
            "SELECT user_id, first_name, last_name, email, password, role
             FROM user_info
             WHERE email = ?
             LIMIT 1"
        );

        if (!$stmt) {
            error_log('Login query preparation failed: ' . $conn->error);
            $errorMessage = 'Unable to log in right now. Please try again.';
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {
                $stmt->bind_result(
                    $user_id,
                    $first_name,
                    $last_name,
                    $stored_email,
                    $password_hash,
                    $role
                );

                $stmt->fetch();

                if (password_verify($password, $password_hash)) {
                    if ($role !== 'customer') {
                        $errorMessage =
                            'Please use the admin login page for this account.';
                    } else {
                        session_regenerate_id(true);

                        $_SESSION['user_id'] = (int)$user_id;
                        $_SESSION['first_name'] = $first_name;
                        $_SESSION['last_name'] = $last_name;
                        $_SESSION['email'] = $stored_email;
                        $_SESSION['role'] = $role;
                        $_SESSION['sp_user'] = [
                            'id' => (int)$user_id,
                            'first_name' => $first_name,
                            'last_name' => $last_name,
                            'name' => trim($first_name . ' ' . $last_name),
                            'email' => $stored_email,
                            'role' => 'customer',
                            'phone' => '',
                        ];

                        header('Location: dashboard.php');
                        exit;
                    }
                } else {
                    $errorMessage = 'Incorrect email address or password.';
                }
            } else {
                $errorMessage = 'Incorrect email address or password.';
            }

            $stmt->close();
        }
    }
}

require_once __DIR__ . '/page_helpers.php';
pageStart('Log In', '');
?>

<main class="auth-page">
    <section class="auth-card">

        <a class="auth-mark logo-auth" href="index.php">
            <img src="logo-sp.png" alt="Salon Project SP logo">
        </a>

        <p class="eyebrow">WELCOME BACK</p>
        <h1>Log In</h1>
        <p class="auth-subtitle">
            Log in to your Salon Project account.
        </p>

        <?php if ($errorMessage !== ''): ?>
            <div class="auth-message" role="alert">
                <p>
                    <?= htmlspecialchars(
                        $errorMessage,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <label for="login-email">Email Address</label>
            <input
                id="login-email"
                name="email"
                type="email"
                placeholder="e.g., maria@email.com"
                autocomplete="email"
                maxlength="255"
                value="<?= htmlspecialchars(
                    $email,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                required
            >

            <label for="login-password">Password</label>
            <input
                id="login-password"
                name="password"
                type="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >

            <button
                class="button button-pink full-button"
                type="submit"
            >
                Log In
            </button>
        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="register.php">Create an account</a>
        </p>

        <p class="auth-switch">
            <a href="admin/login.php">Admin Login</a>
        </p>

        <p class="auth-switch">
            <a href="index.php">← Back to Home</a>
        </p>

    </section>
</main>

<?php salonFooter(); ?>
</body>
</html>
