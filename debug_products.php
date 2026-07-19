<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$products = App\Models\Product::active()->latest()->paginate(24);

echo 'Count: ' . $products->count() . PHP_EOL;
foreach ($products->take(5) as $product) {
    echo $product->id . ' | ' . $product->title . ' | ' . $product->price . PHP_EOL;
}
