<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$hasUsers = Illuminate\Support\Facades\Schema::hasTable('users');
$hasCategories = Illuminate\Support\Facades\Schema::hasTable('categories');
$tables = [];
if ($hasCategories) {
    $tables['categories'] = Illuminate\Support\Facades\DB::table('categories')->count();
}
if ($hasUsers) {
    $tables['users'] = Illuminate\Support\Facades\DB::table('users')->count();
}
print_r(['has_users' => $hasUsers, 'has_categories' => $hasCategories, 'counts' => $tables]);
