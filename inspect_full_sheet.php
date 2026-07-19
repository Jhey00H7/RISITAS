<?php
require __DIR__ . '/vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
$path = __DIR__ . '/SISTEMA DE INVENTARIO- LIBRERÍA RISITAS 2024 (2).xlsm';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$spreadsheet = $reader->load($path);
$sheet = $spreadsheet->getSheetByName('BASE DE DATOS DE PRODUCTOS');
$highestColumn = $sheet->getHighestColumn();
$highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);
echo "Highest column: $highestColumn ($highestColumnIndex)\n";
$rows = $sheet->toArray(null, false, false, false);
$headerRow = null;
foreach ($rows as $i => $row) {
    if (in_array('CODIGO', $row, true)) {
        $headerRow = $i;
        echo "Header row index: $i\n";
        break;
    }
}
if ($headerRow === null) {
    echo "Header row not found\n";
    exit(1);
}
for ($r = $headerRow; $r <= $headerRow + 10; $r++) {
    $row = $rows[$r] ?? [];
    echo "ROW $r: ";
    for ($c = 0; $c < $highestColumnIndex; $c++) {
        $value = $row[$c] ?? '';
        if ($value !== '') {
            echo "$c:" . trim($value) . " | ";
        }
    }
    echo "\n";
}
