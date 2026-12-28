<?php
declare(strict_types=1);

/*
 * Name: DORIS AGYEI
 * Student ID: 22487766
 * Question: 4 - Abstraction
 */

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

// Save report to file
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir)) {
        if (!mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
            throw new RuntimeException("Could not create output directory.");
        }
    }

    $path = $outputDir . '/' . $basename . '.' . $e->getFileExtension();

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $path;
}

// Student score records
$rows = [
    ["Student ID" => "22487766", "Course" => "DCIT 201", "Score" => 85],
    ["Student ID" => "22487767", "Course" => "DCIT 203", "Score" => 76],
    ["Student ID" => "22487768", "Course" => "MATH 121", "Score" => 68]
];

// Create exporters
$csv = new CsvExporter("Student Lab Scores", "2026-12-26");
$markdown = new MarkdownExporter("Student Lab Scores", "2026-12-26");

// Export CSV
echo "CSV REPORT\n";
echo "-----------------------------\n";
echo $csv->export($rows) . "\n\n";

// Export Markdown
echo "MARKDOWN REPORT\n";
echo "-----------------------------\n";
echo $markdown->export($rows) . "\n\n";

// Save files
echo "SAVED REPORTS\n";
echo "-----------------------------\n";

echo saveReport($csv, $rows, "lab_scores") . "\n";
echo saveReport($markdown, $rows, "lab_scores") . "\n";

// Test abstract class instantiation
try {
    $invalid = new ReportExporter("Test", "2026-12-26");
} catch (Error $e) {
    echo "Abstract class rejected: " . $e->getMessage() . "\n";
}