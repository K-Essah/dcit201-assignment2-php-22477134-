<?php

//Kwabena Apea Essah - 22477134
//Q4

declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

// Create student score records
$rows = [
    [
        "Student ID" => "22477100",
        "Name" => "Oliver",
        "Score" => 85
    ],
    [
        "Student ID" => "22477101",
        "Name" => "Yaw",
        "Score" => 76
    ],
    [
        "Student ID" => "22477102",
        "Name" => "Kofi",
        "Score" => 92
    ]
];

// Create exporters
$date = date('Y-m-d');
$csv = new CsvExporter("Student Scores Report", $date);
$markdown = new MarkdownExporter("Student Scores Report", $date);

// Export CSV
echo "CSV REPORT:" . PHP_EOL;
echo $csv->export($rows) . PHP_EOL;

// Export Markdown
echo PHP_EOL . "MARKDOWN REPORT:" . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL;

// Save both reports
echo PHP_EOL . "SAVING REPORTS:" . PHP_EOL;
saveReport($csv, $rows, "student-scores");
saveReport($markdown, $rows, "student-scores");

echo "CSV saved to: output\student-scores.csv" . PHP_EOL;
echo "Markdown saved to: output\student-scores.md" . PHP_EOL;

// Test that abstract class cannot be instantiated
echo PHP_EOL . "TESTING ABSTRACT CLASS:" . PHP_EOL;
try {
    $report = new ReportExporter("Test Report", $date);
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated directly." . PHP_EOL;
}