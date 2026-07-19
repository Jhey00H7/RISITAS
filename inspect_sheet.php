<?php
require __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
$path = __DIR__ . '/SISTEMA DE INVENTARIO- LIBRERÍA RISITAS 2024 (2).xlsm';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$spreadsheet = $reader->load($path);
$sheet = $spreadsheet->getSheetByName('BASE DE DATOS DE PRODUCTOS');
$rows = $sheet->toArray(null, false, false, false);
for ($i = 0; $i < 8; $i++) {
    $row = $rows[$i] ?? [];
    echo "ROW $i:\n";
    foreach ($row as $idx => $value) {
        if ($value !== null && $value !== '') {
            echo "  [{$idx}] => {$value}\n";
        }
    }
}
