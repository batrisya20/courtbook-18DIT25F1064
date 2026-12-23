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

requireLogin();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$errorMessage = '';

// Remove one booking securely.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validCsrf()) {

        $errorMessage = 'Invalid request. Please refresh and try again.';

    } else {

        $removeIndex = filter_input(
            INPUT_POST,
            'removeIndex',
            FILTER_VALIDATE_INT
        );

        if (
            $removeIndex !== false &&
            $removeIndex !== null &&
            isset($_SESSION['cart'][$removeIndex])
        ) {

            array_splice($_SESSION['cart'], $removeIndex, 1);

            header('Location: cart.php');
            exit;

        } else {

            $errorMessage = 'Unable to remove the selected booking.';
        }
    }
}

// Calculate total fee.
$totalFee = 0.00;

foreach ($_SESSION['cart'] as $booking) {
    $totalFee += (float) $booking['fee'];
}

$pageTitle = 'Booking Cart';

require_once __DIR__ . '/includes/header.php';
?>

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">
        <h2 class="h5 mb-0">Your Bookings</h2>
    </div>

    <div class="card-body">

        <?php if ($errorMessage !== ''): ?>
            <div class="alert alert-danger">
                <?= escapeHtml($errorMessage) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($_SESSION['cart'])): ?>

            <div class="alert alert-info">
                Your booking cart is currently empty.
            </div>

            <a href="booking_form.php" class="btn btn-primary">
                Make a Booking
            </a>

        <?php else: ?>

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Court</th>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>Hours</th>
                            <th>Fee (RM)</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($_SESSION['cart'] as $index => $booking): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= escapeHtml($booking['courtName']) ?>
                                </td>

                                <td>
                                    <?= escapeHtml($booking['date']) ?>
                                </td>

                                <td>
                                    <?= escapeHtml($booking['startTime']) ?>
                                </td>

                                <td>
                                    <?= escapeHtml($booking['hours']) ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= number_format($booking['fee'], 2) ?>
                                </td>

                                <td>

                                    <form method="POST" action="cart.php">

                                        <input
                                            type="hidden"
                                            name="csrfToken"
                                            value="<?= escapeHtml(csrfToken()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="removeIndex"
                                            value="<?= (int) $index ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                        >
                                            Remove
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="row justify-content-end mt-4">

                <div class="col-md-5">

                    <div class="card bg-light">

                        <div class="card-body">

                            <h3 class="h5">Booking Summary</h3>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <span>Total Bookings:</span>
                                <strong>
                                    <?= count($_SESSION['cart']) ?>
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mt-3">
                                <span>Total Fee:</span>
                                <strong class="text-primary">
                                    RM <?= number_format($totalFee, 2) ?>
                                </strong>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <a href="booking_form.php" class="btn btn-primary mt-4">
                Add Another Booking
            </a>

        <?php endif; ?>

    </div>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>