<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        // Clean invalid imports from prior seeding runs.
        DB::table('products')
            ->where('title', 'like', '=%')
            ->orWhere('slug', 'like', '%iferror%')
            ->delete();

        DB::table('categories')
            ->where('name', 'like', '=%')
            ->orWhere('slug', 'like', '%iferror%')
            ->delete();

        $path = database_path('..') . '/SISTEMA DE INVENTARIO- LIBRERÍA RISITAS 2024 (2).xlsm';
        if (!file_exists($path)) {
            $this->command->warn('No se encontró el archivo de inventario.');
            return;
        }

        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($path);

        $baseSheet = $spreadsheet->getSheetByName('BASE DE DATOS DE PRODUCTOS');
        $inventorySheet = $spreadsheet->getSheetByName('INVENTARIOS');
        $comprasSheet = $spreadsheet->getSheetByName('COMPRAS');
        $ventasSheet = $spreadsheet->getSheetByName('VENTAS');

        if (!$baseSheet || !$inventorySheet) {
            $this->command->warn('No se encontraron las hojas requeridas en el inventario.');
            return;
        }

        $productMap = $this->loadBaseProductMap($baseSheet);
        $purchaseStats = $this->loadPurchaseStats($comprasSheet);
        $salesStats = $this->loadSalesStats($ventasSheet);
        $inventoryPrices = $this->loadInventoryPrices($inventorySheet);

        $rows = $inventorySheet->toArray(null, false, false, false);
        $headerIndex = $this->findHeaderIndex($rows, 'CODIGO');

        if ($headerIndex === null) {
            $this->command->warn('No se encontró la cabecera de inventario.');
            return;
        }

        $headers = array_map(fn($value) => trim(strtoupper((string) $value)), $rows[$headerIndex]);
        $categories = [];

        foreach (range($headerIndex + 1, count($rows) - 1) as $i) {
            $row = $rows[$i] ?? [];
            if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) {
                continue;
            }

            $data = [];
            foreach ($headers as $idx => $header) {
                $data[$header] = $row[$idx] ?? null;
            }

            $code = trim((string) ($data['CODIGO'] ?? ''));
            if ($code === '') {
                continue;
            }

            $nombre = trim((string) ($data['NOMBRE DE PRODUCTO'] ?? ''));
            if ($this->isFormula($nombre) || $nombre === '') {
                $nombre = $productMap[$code]['name'] ?? '';
            }

            $categoria = trim((string) ($data['CATEGORIA'] ?? ''));
            if ($this->isFormula($categoria) || $categoria === '') {
                $categoria = $productMap[$code]['category'] ?? '';
            }
            if ($categoria === '' || $this->isFormula($categoria)) {
                $categoria = 'VARIOS';
            }

            if ($nombre === '' || $this->isFormula($nombre)) {
                $nombre = $code;
            }

            $categoriaKey = Str::slug($categoria);
            if (!isset($categories[$categoriaKey])) {
                DB::table('categories')->updateOrInsert(
                    ['slug' => $categoriaKey],
                    [
                        'name' => $categoria,
                        'slug' => $categoriaKey,
                        'description' => 'Productos de la categoría ' . $categoria,
                        'active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
                $categories[$categoriaKey] = DB::table('categories')->where('slug', $categoriaKey)->value('id');
            }

            $price = $this->parseNumber($inventoryPrices[$code] ?? null);
            $cost = $this->calculateAverageCost($code, $purchaseStats, $this->parseNumber($data['COSTO UNITARIO'] ?? null));
            $stock = $this->calculateStock($code, $purchaseStats, $salesStats);
            $salesPrice = $this->lastSalesPrice($code, $salesStats);
            if ($price <= 0 && $salesPrice > 0) {
                $price = $salesPrice;
            }
            if ($price <= 0 && $cost > 0) {
                $price = round($cost * 1.3, 2);
            }

            DB::table('products')->updateOrInsert(
                ['slug' => Str::slug($code . ' ' . $nombre)],
                [
                    'title' => $nombre ?: $code,
                    'description' => 'Producto cargado desde el sistema de inventario de RISITAS.',
                    'author' => null,
                    'isbn' => null,
                    'publisher' => null,
                    'pages' => null,
                    'publication_year' => null,
                    'price' => $price,
                    'cost' => $cost,
                    'stock' => $stock,
                    'discount_percent' => 0,
                    'image' => $this->imageFor($nombre ?: $code),
                    'long_description' => 'Producto cargado desde el sistema de inventario de RISITAS.',
                    'category_id' => $categories[$categoriaKey] ?? 1,
                    'views' => 0,
                    'rating' => 4.5,
                    'featured' => false,
                    'active' => $stock > 0 || $price > 0,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $this->command->info('Productos cargados desde el inventario.');
    }

    private function loadBaseProductMap($sheet): array
    {
        $rows = $sheet->toArray(null, false, false, false);
        $headerIndex = $this->findHeaderIndex($rows, 'CODIGO');
        if ($headerIndex === null) {
            return [];
        }

        $headers = array_map(fn($value) => trim(strtoupper((string) $value)), $rows[$headerIndex]);
        $productMap = [];

        foreach (range($headerIndex + 1, count($rows) - 1) as $i) {
            $row = $rows[$i] ?? [];
            if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) {
                continue;
            }

            $data = [];
            foreach ($headers as $idx => $header) {
                $data[$header] = $row[$idx] ?? null;
            }

            $code = trim((string) ($data['CODIGO'] ?? ''));
            if ($code === '') {
                continue;
            }

            $productMap[$code] = [
                'name' => trim((string) ($data['NOMBRE DE PRODUCTO'] ?? '')),
                'category' => trim((string) ($data['CATEGORIA'] ?? 'VARIOS')),
            ];
        }

        return $productMap;
    }

    private function loadPurchaseStats($sheet): array
    {
        if (! $sheet) {
            return [];
        }

        $rows = $sheet->toArray(null, false, false, false);
        $headerIndex = $this->findHeaderIndex($rows, 'CODIGO');
        if ($headerIndex === null) {
            return [];
        }

        $headers = array_map(fn($value) => trim(strtoupper((string) $value)), $rows[$headerIndex]);
        $stats = [];

        foreach (range($headerIndex + 1, count($rows) - 1) as $i) {
            $row = $rows[$i] ?? [];
            if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) {
                continue;
            }

            $data = [];
            foreach ($headers as $idx => $header) {
                $data[$header] = $row[$idx] ?? null;
            }

            $code = trim((string) ($data['CODIGO'] ?? ''));
            if ($code === '') {
                continue;
            }

            $cost = $this->parseNumber($data['COSTO UNITARIO'] ?? null);
            $quantity = (int) $this->parseNumber($data['CANTIDAD'] ?? 0);

            $stats[$code]['quantity'] = ($stats[$code]['quantity'] ?? 0) + $quantity;
            $stats[$code]['cost_total'] = ($stats[$code]['cost_total'] ?? 0) + ($cost * $quantity);
            $stats[$code]['cost_entries'] = ($stats[$code]['cost_entries'] ?? 0) + ($quantity > 0 ? $quantity : 0);
        }

        return $stats;
    }

    private function loadSalesStats($sheet): array
    {
        if (! $sheet) {
            return [];
        }

        $rows = $sheet->toArray(null, false, false, false);
        $headerIndex = $this->findHeaderIndex($rows, 'CODIGO');
        if ($headerIndex === null) {
            return [];
        }

        $headers = array_map(fn($value) => trim(strtoupper((string) $value)), $rows[$headerIndex]);
        $stats = [];

        foreach (range($headerIndex + 1, count($rows) - 1) as $i) {
            $row = $rows[$i] ?? [];
            if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) {
                continue;
            }

            $data = [];
            foreach ($headers as $idx => $header) {
                $data[$header] = $row[$idx] ?? null;
            }

            $code = trim((string) ($data['CODIGO'] ?? ''));
            if ($code === '') {
                continue;
            }

            $price = $this->parseNumber($data['PRECIO DE VENTA'] ?? null);
            $quantity = (int) $this->parseNumber($data['CANTIDAD'] ?? 0);

            $stats[$code]['quantity'] = ($stats[$code]['quantity'] ?? 0) + $quantity;
            if ($price > 0) {
                $stats[$code]['last_price'] = $price;
            }
        }

        return $stats;
    }

    private function loadInventoryPrices($sheet): array
    {
        $prices = [];
        if (! $sheet) {
            return $prices;
        }

        $rows = $sheet->toArray(null, false, false, false);
        $headerIndex = $this->findHeaderIndex($rows, 'CODIGO');
        if ($headerIndex === null) {
            return $prices;
        }

        $headers = array_map(fn($value) => trim(strtoupper((string) $value)), $rows[$headerIndex]);
        foreach (range($headerIndex + 1, count($rows) - 1) as $i) {
            $row = $rows[$i] ?? [];
            if (empty(array_filter($row, fn($v) => $v !== null && $v !== ''))) {
                continue;
            }

            $data = [];
            foreach ($headers as $idx => $header) {
                $data[$header] = $row[$idx] ?? null;
            }

            $code = trim((string) ($data['CODIGO'] ?? ''));
            if ($code === '') {
                continue;
            }

            $price = $this->parseNumber($data['PRECIO DE VENTA'] ?? null);
            if ($price > 0) {
                $prices[$code] = $price;
            }
        }

        return $prices;
    }

    private function calculateAverageCost(string $code, array $purchaseStats, float $fallback): float
    {
        if (!empty($purchaseStats[$code]['cost_total']) && !empty($purchaseStats[$code]['cost_entries'])) {
            return round($purchaseStats[$code]['cost_total'] / $purchaseStats[$code]['cost_entries'], 2);
        }

        return $fallback;
    }

    private function calculateStock(string $code, array $purchaseStats, array $salesStats): int
    {
        $purchases = $purchaseStats[$code]['quantity'] ?? 0;
        $sales = $salesStats[$code]['quantity'] ?? 0;
        $stock = $purchases - $sales;

        return max(0, $stock);
    }

    private function lastSalesPrice(string $code, array $salesStats): float
    {
        return $salesStats[$code]['last_price'] ?? 0;
    }

    private function findHeaderIndex(array $rows, string $column): ?int
    {
        foreach ($rows as $i => $row) {
            if (is_array($row) && in_array($column, $row, true)) {
                return $i;
            }
        }

        return null;
    }

    private function parseNumber($value): float
    {
        if ($value === null || $value === '') {
            return 0;
        }

        $text = (string) $value;
        if ($this->isFormula($text)) {
            return 0;
        }

        $text = str_replace(['S/', 's/', ',', ' '], '', $text);
        return (float) $text;
    }

    private function isFormula($value): bool
    {
        return is_string($value) && str_starts_with(trim($value), '=');
    }

    private function imageFor(string $name): string
    {
        $slug = Str::slug($name);
        return 'products/' . $slug . '.jpg';
    }
}
