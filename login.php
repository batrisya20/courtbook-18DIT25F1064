<?php
/*
 * Full Name: Puteri Batrisya Binti Megat Yusuff
 * Student Reg. Number: 18DIT25F1064
 * Class: DIT4D
 * Track & Group: SW4_G3
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/config.php';

if (!empty($_SESSION['userEmail'])) {
    header('Location: index.php');
    exit;
}

$errorMessage = '';
$noticeMessage = '';
$email = '';

if (isset($_GET['status']) && $_GET['status'] === 'timeout') {
    $noticeMessage = 'Your session has expired due to inactivity. Please log in again.';
}

if (!isset($_SESSION['failedAttempts'])) {
    $_SESSION['failedAttempts'] = 0;
}

if (!isset($_SESSION['lockUntil'])) {
    $_SESSION['lockUntil'] = 0;
}

$currentTime = time();

// Reset failed attempts after the lockout expires.
if ($_SESSION['lockUntil'] > 0 && $_SESSION['lockUntil'] <= $currentTime) {
    $_SESSION['failedAttempts'] = 0;
    $_SESSION['lockUntil'] = 0;
}

$remainingTime = max(0, $_SESSION['lockUntil'] - $currentTime);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim((string) filter_input(
        INPUT_POST,
        'email',
        FILTER_SANITIZE_EMAIL
    )));

    $password = (string) ($_POST['password'] ?? '');

    if (!validCsrf()) {

        $errorMessage = 'Invalid request. Please refresh and try again.';

    } elseif ($remainingTime > 0) {

        $errorMessage = 'Too many failed login attempts. Please wait '
            . $remainingTime . ' seconds.';

    } else {

        $users = require __DIR__ . '/data/users.php';

        $loginSuccess = false;

        if (isset($users[$email])) {
            $loginSuccess = password_verify(
                $password,
                $users[$email]['passwordHash']
            );
        }

        if ($loginSuccess) {

            session_regenerate_id(true);

            $_SESSION['userEmail'] = $email;
            $_SESSION['lastActivity'] = time();

            $_SESSION['failedAttempts'] = 0;
            $_SESSION['lockUntil'] = 0;

            header('Location: index.php');
            exit;

        } else {

            $_SESSION['failedAttempts']++;

            if ($_SESSION['failedAttempts'] >= 3) {

                $_SESSION['lockUntil'] = time() + 300;

                $remainingTime = 300;

                $errorMessage = 'Too many failed login attempts. Please wait '
                    . $remainingTime . ' seconds.';

            } else {

                $errorMessage = 'Invalid email or password.';
            }
        }
    }
}

// Show accurate remaining lockout time.
$remainingTime = max(0, $_SESSION['lockUntil'] - time());

if ($remainingTime > 0) {
    $errorMessage = 'Too many failed login attempts. Please wait '
        . $remainingTime . ' seconds.';
}

$pageTitle = 'Log in';

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">

    <div class="col-md-7 col-lg-5">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">

                <h2 class="h5 mb-0">
                    CourtBook Login
                </h2>

            </div>

            <div class="card-body p-4">

                <p class="text-muted">
                    Please log in to book a sports court.
                </p>

                <?php if ($noticeMessage !== ''): ?>

                    <div class="alert alert-warning">
                        <?= escapeHtml($noticeMessage) ?>
                    </div>

                <?php endif; ?>

                <?php if ($errorMessage !== ''): ?>

                    <div class="alert alert-danger">
                        <?= escapeHtml($errorMessage) ?>
                    </div>

                <?php endif; ?>

                <form method="POST" action="login.php">

                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= escapeHtml(csrfToken()) ?>"
                    >

                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            value="<?= escapeHtml($email) ?>"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                        <?= $remainingTime > 0 ? 'disabled' : '' ?>
                    >
                        Log in
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>