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

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    public static function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        $courts = require __DIR__ . '/../../data/courts.php';

        if (!isset($courts[$courtId])) {
            throw new InvalidArgumentException(
                'Invalid court ID.'
            );
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException(
                'Booking must be between 1 and 4 hours.'
            );
        }

        if (!preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime)) {
            throw new InvalidArgumentException(
                'Invalid start time. Use full hours from 08:00.'
            );
        }

        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + $hours > 22) {
            throw new InvalidArgumentException(
                'Booking must end by 22:00.'
            );
        }

        $totalFee = 0.00;

        for ($hour = 0; $hour < $hours; $hour++) {

            $currentHour = $startHour + $hour;

            if ($currentHour >= 17) {
                $totalFee += $courts[$courtId]['peakRate'];
            } else {
                $totalFee += $courts[$courtId]['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
}