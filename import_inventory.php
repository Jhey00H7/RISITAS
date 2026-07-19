<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;

$path = 'SISTEMA DE INVENTARIO- LIBRERÍA RISITAS 2024 (2).xlsm';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$reader->setReadEmptyCells(false);
$spreadsheet = $reader->load($path);

$sheet = $spreadsheet->getSheetByName('BASE DE DATOS DE PRODUCTOS');
$rows = $sheet->toArray(null, false, false, false);

$headerIndex = null;
foreach ($rows as $i => $row) {
    if (is_array($row) && in_array('CODIGO', $row, true)) {
        $headerIndex = $i;
        break;
    }
}

if ($headerIndex === null) {
    echo "No se encontró el encabezado\n";
    exit;
}

$headers = array_map(function ($value) {
    return trim(strtoupper((string) $value));
}, $rows[$headerIndex]);

$products = [];
for ($i = $headerIndex + 1; $i < count($rows); $i++) {
    $row = $rows[$i];
    if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) {
        continue;
    }

    $data = [];
    foreach ($headers as $idx => $header) {
        $data[$header] = $row[$idx] ?? null;
    }

    $codigo = trim((string) ($data['CODIGO'] ?? ''));
    $nombre = trim((string) ($data['NOMBRE DE PRODUCTO'] ?? ''));
    if ($codigo === '' || $nombre === '') {
        continue;
    }

    $categoria = trim((string) ($data['CATEGORIA'] ?? 'VARIOS'));
    $precio = (float) str_replace([',', 'S/', ' '], ['', '', ''], (string) ($data['PRECIO'] ?? 0));
    $costo = (float) str_replace([',', 'S/', ' '], ['', '', ''], (string) ($data['COSTO'] ?? 0));
    $stock = (int) ($data['STOCK'] ?? 0);
    $estado = trim((string) ($data['ESTADO'] ?? 'ACTIVO'));

    $products[] = [
        'code' => $codigo,
        'name' => $nombre,
        'category' => $categoria,
        'price' => $precio ?: 0,
        'cost' => $costo ?: 0,
        'stock' => $stock ?: 0,
        'active' => strtolower($estado) !== 'inactivo' && strtolower($estado) !== 'no' && $estado !== '',
    ];
}

$products = array_slice($products, 0, 40);

foreach ($products as $product) {
    echo $product['code'] . ' | ' . $product['name'] . ' | ' . $product['category'] . ' | ' . $product['price'] . ' | ' . $product['stock'] . PHP_EOL;
}
