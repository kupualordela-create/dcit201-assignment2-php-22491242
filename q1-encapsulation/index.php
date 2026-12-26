<?php
declare(strict_types=1);

/**
 * Name: Raphael Delali Kupualor
 * Student ID: 22491242
 * Question: Q1 - Encapsulation
 */

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22491242', '  Raphael Delali Kupualor  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

echo "Add DCIT 201 (84.5): " . ($record->addScore('DCIT 201', 84.5) ? 'OK' : 'REJECTED') . "\n";
echo "Add DCIT 203 (72.0): " . ($record->addScore('DCIT 203', 72.0) ? 'OK' : 'REJECTED') . "\n";
echo "Add MATH 223 (105.0): " . ($record->addScore('MATH 223', 105.0) ? 'OK' : 'REJECTED') . "\n";
echo "Add DCIT 201 duplicate: " . ($record->addScore('DCIT 201', 90.0) ? 'OK' : 'REJECTED') . "\n";
echo "Add bad code 'dcit201': " . ($record->addScore('dcit201', 80.0) ? 'OK' : 'REJECTED') . "\n";

echo "Courses: {$record->getCourseCount()}, Average: {$record->getAverage()}\n";
echo "Grade DCIT 201: {$record->getGrade('DCIT 201')}\n";
echo "Grade DCIT 203: {$record->getGrade('DCIT 203')}\n";
echo "Grade STAT 221: {$record->getGrade('STAT 221')}\n";

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

try {
    var_dump($record->scores);
} catch (Throwable $e) {
    echo "Private \$scores blocked: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "Readonly \$studentId blocked: {$e->getMessage()}\n";
}