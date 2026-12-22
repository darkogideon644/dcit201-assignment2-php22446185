<?php
// Name: Darko Gideon  Student ID: 22446185
declare(strict_types=1);

require_once __DIR__ . '/Exporters.php';

$rows = [
    ['Student ID' => '11012345', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '11012346', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '11012347', 'Name' => 'Efua Sam', 'Score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', $date),
    new MarkdownExporter('DCIT 201 Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows), PHP_EOL;
    echo 'Saved: ', saveReport($exporter, $rows, 'lab-scores'), PHP_EOL, PHP_EOL;
}

try {
} catch (Error $e) {
    echo 'Caught: ', $e->getMessage(), PHP_EOL;

}