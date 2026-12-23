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

date_default_timezone_set('Asia/Kuala_Lumpur');

// Secure session settings.
if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Session timeout: 10 minutes.
define('SESSION_TIMEOUT', 600);

// Project paths.
define('BASE_PATH', dirname(__DIR__));
define('LOG_FILE', BASE_PATH . '/logs/app.log');

// Initialise booking cart.
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Escape HTML output.
function escapeHtml(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Generate or retrieve CSRF token.
function csrfToken(): string
{
    if (empty($_SESSION['csrfToken'])) {
        $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrfToken'];
}

// Validate CSRF token.
function validCsrf(): bool
{
    $submittedToken = $_POST['csrfToken'] ?? '';

    return is_string($submittedToken)
        && hash_equals(csrfToken(), $submittedToken);
}

// Log application errors.
function logAppError(Throwable $exception): void
{
    $message = '[' . date('Y-m-d H:i:s') . '] '
        . get_class($exception) . ': '
        . $exception->getMessage()
        . PHP_EOL;

    error_log($message, 3, LOG_FILE);
}