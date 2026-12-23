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

require_once __DIR__ . '/config.php';

function requireLogin(): void
{
    // Redirect users who are not logged in.
    if (empty($_SESSION['userEmail'])) {
        header('Location: login.php');
        exit;
    }

    // Get last activity time.
    $lastActivity = $_SESSION['lastActivity'] ?? time();

    // Check session timeout.
    if (time() - $lastActivity >= SESSION_TIMEOUT) {

        // Clear all session data.
        $_SESSION = [];

        // Regenerate session ID to invalidate the old ID.
        session_regenerate_id(true);

        // Redirect to login page.
        header('Location: login.php?status=timeout');
        exit;
    }

    // Update last activity.
    $_SESSION['lastActivity'] = time();
}