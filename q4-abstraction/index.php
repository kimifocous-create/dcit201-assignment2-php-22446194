<?php
// Name: Manaf Sulemani | Student ID: 22446194 | Question 4
declare(strict_types=1);

require __DIR__ . '/exporters.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10000003', 'Name' => 'Efua Owusu', 'Score' => 91],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-26'),
    new MarkdownExporter('Lab Scores', '2026-12-26'),
];
foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', '2026-12-26');
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
