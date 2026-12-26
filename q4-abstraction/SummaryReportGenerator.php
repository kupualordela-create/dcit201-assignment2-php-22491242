<?php
declare(strict_types=1);

require_once __DIR__ . '/ReportGenerator.php';

class SummaryReportGenerator extends ReportGenerator
{
    protected function formatBody(array $rows): string
    {
        if ($rows === []) {
            return 'No records available.';
        }

        $lines = [];
        foreach ($rows as $index => $row) {
            $num = $index + 1;
            $course = (string) ($row['course'] ?? 'N/A');
            $score = (string) ($row['score'] ?? 'N/A');
            $status = (string) ($row['status'] ?? 'N/A');
            $lines[] = sprintf('%d. %s — Score: %s (%s)', $num, $course, $score, $status);
        }

        return implode(PHP_EOL, $lines);
    }

    protected function formatFooter(int $rowCount): string
    {
        return sprintf('Total entries summarized: %d', $rowCount);
    }
}