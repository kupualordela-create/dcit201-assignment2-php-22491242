<?php
declare(strict_types=1);

/**
 * DCIT 201 Assignment 2 - Question 3: Polymorphism
 * Name: Raphael Delali Kupualor
 * Student ID: 22491242
 */

require_once __DIR__ . '/MobileMoneyPayment.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CheckoutService.php';

$checkout = new CheckoutService();
$methods = [
    new MobileMoneyPayment('MTN MoMo', '0240000000'),
    new CardPayment('4821', 'Mastercard'),
];

foreach ($checkout->processBatch($methods, 85.0) as $receipt) {
    echo $receipt . PHP_EOL;
}