<?php
require __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
$path = __DIR__ . '/SISTEMA DE INVENTARIO- LIBRERÍA RISITAS 2024 (2).xlsm';
if (!file_exists($path)) {
    echo "File not found: $path\n";
    exit(1);
}
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$spreadsheet = $reader->load($path);
$names = $spreadsheet->getSheetNames();
echo "Sheets:\n";
foreach ($names as $index => $name) {
    echo "  [$index] $name\n";
}
foreach ($names as $name) {
    echo "\n--- SHEET: $name ---\n";
    $sheet = $spreadsheet->getSheetByName($name);
    $rows = $sheet->toArray(null, false, false, false);
    for ($r = 0; $r < min(15, count($rows)); $r++) {
        $row = $rows[$r];
        $cells = [];
        foreach ($row as $c => $cell) {
            if ($cell !== null && $cell !== '') {
                $cells[] = "$c:" . trim($cell);
            }
        }
        if (!empty($cells)) {
            echo "ROW $r: " . implode(' | ', $cells) . "\n";
        }
    }
}
