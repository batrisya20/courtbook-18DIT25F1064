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

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

use App\Booking\FeeCalculator;

requireLogin();

$courts = require __DIR__ . '/data/courts.php';

$errors = [];
$successMessage = '';

$courtId = (string) (
    $_POST['courtId']
    ?? $_COOKIE['preferred_court']
    ?? 'C01'
);

$date = (string) ($_POST['date'] ?? '');
$startTime = (string) ($_POST['startTime'] ?? '08:00');
$hours = (string) ($_POST['hours'] ?? '1');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate CSRF token.
    if (!validCsrf()) {
        $errors[] = 'Invalid request. Please refresh and try again.';
    }

    // Validate selected court.
    if (!isset($courts[$courtId])) {
        $errors[] = 'Please select a valid court.';
    }

    // Validate booking date.
    $dateObject = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {

        $errors[] = 'Please enter a valid date.';

    } elseif ($dateObject < new DateTimeImmutable('today')) {

        $errors[] = 'Booking date cannot be in the past.';
    }

    // Validate booking duration.
    $validHours = filter_var(
        $hours,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1,
                'max_range' => 4
            ]
        ]
    );

    if ($validHours === false) {
        $errors[] = 'Booking duration must be between 1 and 4 hours.';
    }

    // Validate start time.
    if (!preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime)) {

        $errors[] = 'Start time must be a full hour between 08:00 and 21:00.';

    } elseif (
        $validHours !== false &&
        ((int) substr($startTime, 0, 2) + $validHours > 22)
    ) {

        $errors[] = 'Booking must end by 22:00.';
    }

    // Process booking only when all validation passes.
    if (empty($errors)) {

        try {

            $totalFee = FeeCalculator::calculateBookingFee(
                $courtId,
                $startTime,
                $validHours
            );

            $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'courtName' => $courts[$courtId]['name'],
                'date' => $date,
                'startTime' => $startTime,
                'hours' => $validHours,
                'fee' => $totalFee
            ];

            // Remember the last selected court for 30 days.
            setcookie(
                'preferred_court',
                $courtId,
                [
                    'expires' => time() + (30 * 24 * 60 * 60),
                    'path' => '/',
                    'secure' => !empty($_SERVER['HTTPS'])
                        && $_SERVER['HTTPS'] !== 'off',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]
            );

            $successMessage = 'Booking added successfully. Fee: RM '
                . number_format($totalFee, 2);

        } catch (InvalidArgumentException $exception) {

            $errors[] = 'Unable to process booking. Please check your details.';

            logAppError($exception);
        }
    }
}

$pageTitle = 'Book a Court';

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h2 class="h5 mb-0">Court Booking Form</h2>
            </div>

            <div class="card-body p-4">

                <p class="text-muted">
                    Complete the details below to book a sports court.
                </p>

                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger">
                        <?= escapeHtml($error) ?>
                    </div>
                <?php endforeach; ?>

                <?php if ($successMessage !== ''): ?>
                    <div class="alert alert-success">
                        <?= escapeHtml($successMessage) ?>

                        <div class="mt-2">
                            <a href="cart.php" class="btn btn-success btn-sm">
                                View Cart
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="booking_form.php" novalidate>

                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= escapeHtml(csrfToken()) ?>"
                    >

                    <div class="mb-3">
                        <label for="courtId" class="form-label">
                            Select Court
                        </label>

                        <select
                            name="courtId"
                            id="courtId"
                            class="form-select"
                            required
                        >
                            <?php foreach ($courts as $court): ?>
                                <option
                                    value="<?= escapeHtml($court['id']) ?>"
                                    <?= $courtId === $court['id'] ? 'selected' : '' ?>
                                >
                                    <?= escapeHtml($court['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">
                            Booking Date
                        </label>

                        <input
                            type="date"
                            name="date"
                            id="date"
                            class="form-control"
                            value="<?= escapeHtml($date) ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="startTime" class="form-label">
                            Start Time
                        </label>

                        <select
                            name="startTime"
                            id="startTime"
                            class="form-select"
                            required
                        >
                            <?php for ($hour = 8; $hour <= 21; $hour++): ?>
                                <?php $time = sprintf('%02d:00', $hour); ?>

                                <option
                                    value="<?= $time ?>"
                                    <?= $startTime === $time ? 'selected' : '' ?>
                                >
                                    <?= $time ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="hours" class="form-label">
                            Number of Hours
                        </label>

                        <input
                            type="number"
                            name="hours"
                            id="hours"
                            class="form-control"
                            min="1"
                            max="4"
                            value="<?= escapeHtml($hours) ?>"
                            required
                        >

                        <div class="form-text">
                            Minimum 1 hour and maximum 4 hours.
                        </div>
                    </div>

                    <div class="d-grid gap-2">

                        <button type="submit" class="btn btn-primary">
                            Add Booking
                        </button>

                        <a href="cart.php" class="btn btn-outline-secondary">
                            View Cart
                        </a>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>