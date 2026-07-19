<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$count = App\Models\Product::count();
echo 'Products: ' . $count . PHP_EOL;
$first = App\Models\Product::query()->where('active', 1)->first();
if ($first) {
    echo $first->title . PHP_EOL;
    echo $first->price . PHP_EOL;
}
