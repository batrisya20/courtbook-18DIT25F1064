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

// Set $pageTitle before loading this file.
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle ?? 'CourtBook') ?>
    </title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            CourtBook
        </a>

        <div class="d-flex gap-3">

            <?php if (!empty($_SESSION['userEmail'])): ?>

                <a class="link-light text-decoration-none"
                   href="booking_form.php">
                    Book
                </a>

                <a class="link-light text-decoration-none"
                   href="cart.php">
                    Cart
                </a>

                <a class="link-light text-decoration-none"
                   href="logout.php">
                    Log out
                </a>

            <?php else: ?>

                <a class="link-light text-decoration-none"
                   href="login.php">
                    Log in
                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>

<main class="container py-4">

    <h1 class="h3 mb-4">
        <?= htmlspecialchars($pageTitle ?? 'CourtBook') ?>
    </h1>