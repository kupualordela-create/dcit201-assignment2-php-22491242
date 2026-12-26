<?php
declare(strict_types=1);

require_once __DIR__ . '/SummaryReportGenerator.php';
require_once __DIR__ . '/CsvReportGenerator.php';

$records = [
    ['course' => 'DCIT 201', 'score' => 84.5, 'status' => 'PASS'],
    ['course' => 'DCIT 203', 'score' => 72.0, 'status' => 'PASS'],
    ['course' => 'MATH 223', 'score' => 45.0, 'status' => 'RETAKE'],
];

$summaryGen = new SummaryReportGenerator('Semester Course Standing');
$csvGen = new CsvReportGenerator('Semester Course Standing');

$summaryFile = $summaryGen->generate($records, __DIR__ . '/output/summary_report.txt');
$csvFile = $csvGen->generate($records, __DIR__ . '/output/courses_report.csv');

echo "Generated: {$summaryFile}" . PHP_EOL;
echo "Generated: {$csvFile}" . PHP_EOL;
echo "--- summary_report.txt ---" . PHP_EOL;
echo file_get_contents($summaryFile);
echo "--- courses_report.csv ---" . PHP_EOL;
echo file_get_contents($csvFile);