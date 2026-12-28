<?php
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ['Name' => 'Ama Mensah', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Name' => 'Kofi Boateng', 'Course' => 'DCIT 201', 'Score' => 72],
    ['Name' => 'Esi Owusu', 'Course' => 'DCIT 201', 'Score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Student Scores', $date),
    new MarkdownExporter('Student Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to: " . saveReport($exporter, $rows, 'student-scores') . "\n\n";
}

try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
