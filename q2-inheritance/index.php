<?php
declare(strict_types=1);

require_once __DIR__ . '/DigitalProduct.php';
require_once __DIR__ . '/PhysicalProduct.php';

$ebook = new DigitalProduct('DIG-201', 'PHP 8 OOP Notes', 45.0, 'PDF', 4.8);
$book  = new PhysicalProduct('PHY-203', 'Digital Logic Workbook', 120.0, 0.75, 20.0);

echo $ebook->getSummary() . PHP_EOL;
echo 'SKU: ' . $ebook->getSku() . PHP_EOL;
echo $book->getSummary() . PHP_EOL;
echo 'SKU: ' . $book->getSku() . PHP_EOL;

// Uncomment the class below to capture the PHP final-method override fatal error for README.md:
// class InvalidOverrideProduct extends Product {
//     public function getSku(): string {
//         return 'OVERRIDE';
//     }
// }