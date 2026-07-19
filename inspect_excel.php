<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$path = 'SISTEMA DE INVENTARIO- LIBRERÍA RISITAS 2024 (2).xlsm';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$reader->setReadEmptyCells(false);
$spreadsheet = $reader->load($path);
$sheet = $spreadsheet->getActiveSheet();
$rows = $sheet->toArray(null, false, false, false);

foreach (array_slice($rows, 0, 40) as $row) {
    echo implode(' | ', array_filter($row, fn($v) => $v !== null && $v !== '')) . PHP_EOL;
}
