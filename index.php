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

$courts = require __DIR__ . '/data/courts.php';

$pageTitle = 'Available Courts';

require_once __DIR__ . '/includes/header.php';
?>

<!-- WELCOME SECTION -->
<div class="alert alert-primary p-4 mb-4">

    <h2 class="h4 fw-bold">
        Welcome to CourtBook
    </h2>

    <p class="mb-0">
        Browse our sports courts, compare hourly rates
        and make your booking easily.
    </p>

</div>


<!-- COURT SECTION -->
<div class="mb-4">

    <h2 class="h4 fw-bold">
        Our Courts
    </h2>

    <p class="text-muted">
        Choose your preferred sports court below.
    </p>

</div>


<div class="row g-3">

    <?php foreach ($courts as $court): ?>

        <div class="col-md-6 col-lg-4">

            <div class="card h-100 shadow-sm">

                <div class="card-body">

                    <span class="badge bg-secondary mb-2">
                        <?= htmlspecialchars(
                            $court['id'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </span>

                    <h3 class="h5 card-title">
                        <?= htmlspecialchars(
                            $court['name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </h3>

                    <p class="text-muted">
                        <?= htmlspecialchars(
                            $court['type'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <div class="bg-light rounded p-3 mb-3">

                        <div class="row">

                            <div class="col-6">

                                <small class="text-muted">
                                    Normal Rate
                                </small>

                                <p class="fw-bold mb-0">
                                    RM <?= number_format(
                                        $court['normalRate'],
                                        2
                                    ) ?>
                                </p>

                                <small class="text-muted">
                                    per hour
                                </small>

                            </div>

                            <div class="col-6">

                                <small class="text-muted">
                                    Peak Rate
                                </small>

                                <p class="fw-bold text-danger mb-0">
                                    RM <?= number_format(
                                        $court['peakRate'],
                                        2
                                    ) ?>
                                </p>

                                <small class="text-muted">
                                    per hour
                                </small>

                            </div>

                        </div>

                    </div>

                    <?php if (!empty($_SESSION['userEmail'])): ?>

                        <a href="booking_form.php"
                           class="btn btn-primary w-100">
                            Book Now
                        </a>

                    <?php else: ?>

                        <a href="login.php"
                           class="btn btn-outline-primary w-100">
                            Log in to Book
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>


<!-- BOOKING INFORMATION -->
<div class="card mt-4 mb-4">

    <div class="card-body">

        <h2 class="h5 fw-bold mb-3">
            Booking Information
        </h2>

        <div class="row">

            <div class="col-md-6">

                <ul class="mb-md-0">

                    <li class="mb-2">
                        Operating hours: 8:00 AM - 10:00 PM
                    </li>

                    <li>
                        Booking duration: 1 to 4 hours
                    </li>

                </ul>

            </div>

            <div class="col-md-6">

                <ul class="mb-0">

                    <li class="mb-2">
                        Peak hours: 5:00 PM - 10:00 PM
                    </li>

                    <li>
                        10% discount for bookings of
                        3 hours or more
                    </li>

                </ul>

            </div>

        </div>

    </div>

</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>