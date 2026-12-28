<?php // Edwin Eyram Kedzi | 22490260 | Q4
require_once __DIR__ . '/ReportExporter.php';


function saveReport($exporter, array $rows, string $filename): string
{
    $path = __DIR__ . '/' . $filename . '.csv';
    if (file_put_contents($path, $exporter->export($rows)) === false) {
        throw new RuntimeException('Unable to save report: ' . $path);
    }

    return $path;
}

$rows = [
    ['student' => 'Ama', 'score' => 88],
    ['student' => 'Kofi', 'score' => 74],
    ['student' => 'Esi', 'score' => 92],
];
$exporterClass = 'CsvExporter';
foreach ([new $exporterClass('Lab 1', '2026-12-28')] as $exp) {
    echo $exp->export($rows) . "\n\n";
    echo "Saved: " . saveReport($exp, $rows, 'scores') . "\n";
}
try {
    $abstractExporterClass = 'ReportExporter';
    new $abstractExporterClass('X', '2026-12-28');
} catch (Throwable $e) {
    echo $e->getMessage() . "\n";
}