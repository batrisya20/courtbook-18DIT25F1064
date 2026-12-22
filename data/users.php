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

// Three test accounts with hashed passwords.
return [
    'admin@test.com' => [
        'email' => 'admin@test.com',
        'passwordHash' => password_hash('Admin123!', PASSWORD_DEFAULT)
    ],

    'user1@test.com' => [
        'email' => 'user1@test.com',
        'passwordHash' => password_hash('User123!', PASSWORD_DEFAULT)
    ],

    'user2@test.com' => [
        'email' => 'user2@test.com',
        'passwordHash' => password_hash('User456!', PASSWORD_DEFAULT)
    ]
];