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
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use App\Booking\FeeCalculator;

try {

    // Intentionally invalid court ID for testing.
    $fee = FeeCalculator::calculateBookingFee(
        'C99',
        '16:00',
        3
    );

    echo 'Fee: RM ' . number_format($fee, 2);

} catch (InvalidArgumentException $exception) {

    // Record the exception in logs/app.log.
    logAppError($exception);

    // Show a safe message instead of technical details.
    echo 'Test completed: Invalid court was rejected and logged.';
}