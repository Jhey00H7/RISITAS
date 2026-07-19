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

// Crear directorio para imágenes si no existe
$imageDir = 'public/images/productos';
if (!is_dir($imageDir)) {
    mkdir($imageDir, 0755, true);
}

$productos = [];
$categorias = [];

// Procesar filas (saltar encabezados)
foreach (array_slice($rows, 3) as $index => $row) {
    if (empty($row[0]) && empty($row[1])) {
        continue; // Saltar filas vacías
    }

    $codigo = trim($row[0] ?? '');
    $nombre = trim($row[1] ?? '');
    $categoria = trim($row[2] ?? 'SIN CATEGORÍA');

    if (empty($nombre)) continue;

    // Agregar a array de productos
    $productos[] = [
        'codigo' => $codigo,
        'nombre' => $nombre,
        'categoria' => $categoria,
        'index' => $index + 4
    ];

    // Registrar categorías
    if (!in_array($categoria, $categorias)) {
        $categorias[] = $categoria;
    }

    // Generar imagen para el producto
    $nombreCorto = substr($nombre, 0, 30);
    $nombreArchivo = slugify($codigo . '-' . $nombre) . '.png';
    $rutaImagen = "$imageDir/$nombreArchivo";

    // Solo crear si no existe
    if (!file_exists($rutaImagen)) {
        crearImagenProducto($nombre, $categoria, $rutaImagen);
    }

    echo "✓ Producto: $codigo | $nombre | $categoria" . PHP_EOL;
}

echo "\n" . str_repeat("=", 80) . "\n";
echo "RESUMEN:\n";
echo "Total de productos: " . count($productos) . "\n";
echo "Categorías encontradas: " . count($categorias) . "\n";
echo "Categorías: " . implode(", ", $categorias) . "\n";
echo str_repeat("=", 80) . "\n";

// Guardar JSON con datos
$jsonData = [
    'total' => count($productos),
    'categorias' => $categorias,
    'productos' => $productos
];

file_put_contents('storage/app/productos_inventario.json', json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "\n✓ Datos guardados en: storage/app/productos_inventario.json\n";

// Funciones auxiliares
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = preg_replace('~-+~', '-', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    return $text;
}

function crearImagenProducto($nombre, $categoria, $rutaImagen) {
    try {
        // Colores por categoría (RGB)
        $colores = [
            'CUADERNOS' => [59, 130, 246],      // Azul
            'PAPELES' => [34, 197, 94],         // Verde
            'LAPICES' => [251, 146, 60],        // Naranja
            'TEMPERAS' => [236, 72, 153],       // Rosa
            'LIBROS' => [139, 92, 246],         // Púrpura
            'SIN CATEGORÍA' => [156, 163, 175]  // Gris
        ];

        $colorRGB = $colores[$categoria] ?? $colores['SIN CATEGORÍA'];

        // Crear imagen de 400x300
        $img = imagecreatetruecolor(400, 300);
        $bgColor = imagecolorallocate($img, $colorRGB[0], $colorRGB[1], $colorRGB[2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        $darkText = imagecolorallocate($img, 30, 30, 30);

        // Rellenar fondo
        imagefill($img, 0, 0, $bgColor);

        // Agregar texto del nombre (centrado, grande)
        $nombreCorto = strlen($nombre) > 40 ? substr($nombre, 0, 40) . '...' : $nombre;
        
        // Usar fuente nativa de PHP (fuente de tamaño 5 es la más grande disponible sin TTF)
        // Dividir nombre en líneas si es muy largo
        $palabras = explode(' ', $nombreCorto);
        $lineas = [];
        $lineaActual = '';
        
        foreach ($palabras as $palabra) {
            if (strlen($lineaActual . ' ' . $palabra) > 30) {
                $lineas[] = $lineaActual;
                $lineaActual = $palabra;
            } else {
                $lineaActual .= ($lineaActual ? ' ' : '') . $palabra;
            }
        }
        $lineas[] = $lineaActual;

        // Dibujar líneas de texto
        $yInicio = 80;
        $yGap = 40;
        
        foreach ($lineas as $i => $linea) {
            $x = 200 - (strlen($linea) * 10 / 2); // Aproximadamente centrado
            imagestring($img, 5, $x, $yInicio + ($i * $yGap), $linea, $white);
        }

        // Agregar categoría abajo
        $textoCategoria = 'Categoría: ' . strtoupper($categoria);
        $xCategoria = 200 - (strlen($textoCategoria) * 7 / 2);
        imagestring($img, 3, $xCategoria, 260, $textoCategoria, $white);

        // Agregar borde
        imagerectangle($img, 0, 0, 399, 299, $darkText);

        // Guardar imagen
        imagepng($img, $rutaImagen);
        imagedestroy($img);
        return true;
    } catch (\Exception $e) {
        echo "Error creando imagen para $nombre: " . $e->getMessage() . "\n";
        return false;
    }
}
?>
