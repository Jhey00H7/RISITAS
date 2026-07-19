<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$products = App\Models\Product::orderBy('id')->limit(10)->get();
foreach ($products as $product) {
    echo $product->id . '|' . $product->title . '|' . $product->price . '|' . $product->stock . '|' . $product->category_id . PHP_EOL;
}

$categories = DB::table('categories')->limit(10)->get();
foreach ($categories as $category) {
    echo 'CAT|' . $category->id . '|' . $category->name . '|' . $category->slug . PHP_EOL;
}
