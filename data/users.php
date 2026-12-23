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
    'haikal21@gmail.com' => [
        'email' => 'haikal21@gmail.com',
        'passwordHash' => password_hash('Haikal123!', PASSWORD_DEFAULT)
    ],

    'aina22@gmail.com' => [
        'email' => 'aina22@gmail.com',
        'passwordHash' => password_hash('Aina123!', PASSWORD_DEFAULT)
    ],

    'danish23@gmail.com' => [
        'email' => 'danish23@gmail.com',
        'passwordHash' => password_hash('Danish123!', PASSWORD_DEFAULT)
    ]
];