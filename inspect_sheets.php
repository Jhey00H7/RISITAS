<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

$path = 'SISTEMA DE INVENTARIO- LIBRERÍA RISITAS 2024 (2).xlsm';
$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$reader->setReadEmptyCells(false);
$spreadsheet = $reader->load($path);
print_r($spreadsheet->getSheetNames());
