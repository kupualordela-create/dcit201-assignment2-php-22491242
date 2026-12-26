<?php
declare(strict_types=1);

require_once __DIR__ . '/ReportGenerator.php';

class CsvReportGenerator extends ReportGenerator
{
    protected function formatBody(array $rows): string
    {
        $lines = ['course,score,status'];
        foreach ($rows as $row) {
            $course = str_replace('"', '""', (string) ($row['course'] ?? ''));
            $score = str_replace('"', '""', (string) ($row['score'] ?? ''));
            $status = str_replace('"', '""', (string) ($row['status'] ?? ''));
            $lines[] = sprintf('"%s","%s","%s"', $course, $score, $status);
        }

        return implode(PHP_EOL, $lines);
    }

    protected function formatFooter(int $rowCount): string
    {
        return "# rows_exported={$rowCount}";
    }
}