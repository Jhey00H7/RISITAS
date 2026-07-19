<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', 'App\Http\Controllers\PageController@index')->name('index');
Route::get('/productos', 'App\Http\Controllers\ProductController@index')->name('productos');
Route::get('/productos/{id}', 'App\Http\Controllers\ProductController@show')->name('producto.show');

// Blog Routes
Route::get('/blog', 'App\Http\Controllers\BlogController@index')->name('blog.index');
Route::get('/blog/{slug}', 'App\Http\Controllers\BlogController@show')->name('blog.show');

// Pages Routes
Route::get('/nosotros', 'App\Http\Controllers\PageController@about')->name('about');
Route::get('/contacto', 'App\Http\Controllers\PageController@contact')->name('contact');
Route::post('/enviar-contacto', 'App\Http\Controllers\PageController@sendContact')->name('contact.send');
Route::get('/galeria-demo', fn() => view('pages.galeria-demo'))->name('galeria.demo');

// Cart Routes
Route::get('/carrito', 'App\Http\Controllers\CartController@index')->name('cart.index');
Route::post('/carrito/agregar', 'App\Http\Controllers\CartController@add')->name('cart.add');
Route::post('/carrito/actualizar', 'App\Http\Controllers\CartController@update')->name('cart.update');
Route::post('/carrito/eliminar', 'App\Http\Controllers\CartController@remove')->name('cart.remove');

// Checkout Routes
Route::get('/checkout', 'App\Http\Controllers\CheckoutController@index')->name('checkout.index')->middleware('auth');
Route::post('/procesar-compra', 'App\Http\Controllers\CheckoutController@process')->name('checkout.process')->middleware('auth');
Route::get('/checkout/exito/{order}', 'App\Http\Controllers\CheckoutController@success')->name('checkout.success')->middleware('auth');

// Auth Routes (Manual or using Laravel Fortify)
Route::get('/login', 'App\Http\Controllers\AuthController@showLogin')->name('login');
Route::post('/login', 'App\Http\Controllers\AuthController@login');

Route::get('/registro', 'App\Http\Controllers\AuthController@showRegister')->name('register');
Route::post('/registro', 'App\Http\Controllers\AuthController@register');

Route::post('/logout', 'App\Http\Controllers\AuthController@logout')->name('logout')->middleware('auth');

// User Routes (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/perfil', 'App\Http\Controllers\UserController@profile')->name('profile');
    Route::get('/mis-pedidos', 'App\Http\Controllers\UserController@orders')->name('orders');
    Route::get('/mis-pedidos/{id}', 'App\Http\Controllers\UserController@orderDetail')->name('order.detail');
    Route::get('/mis-pedidos/{id}/factura', 'App\Http\Controllers\UserController@downloadInvoice')->name('order.pdf');
});

// Admin Routes (Protected by admin role)
Route::name('admin.')->middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', 'App\Http\Controllers\Admin\DashboardController@index')->name('dashboard');
    
    // Products Management
    Route::resource('productos', 'App\Http\Controllers\Admin\ProductController');
    
    // Categories Management
    Route::resource('categorias', 'App\Http\Controllers\Admin\CategoryController');
    
    // Orders Management
    Route::get('pedidos/{pedido}/factura', 'App\Http\Controllers\Admin\OrderController@downloadInvoice')->name('pedidos.pdf');
    Route::resource('pedidos', 'App\Http\Controllers\Admin\OrderController')->only(['index', 'show', 'update']);
    
    // Users Management
    Route::resource('usuarios', 'App\Http\Controllers\Admin\UserController');
    
    // Reports
    Route::get('/reportes', 'App\Http\Controllers\Admin\ReportController@index')->name('reports');
    Route::get('/reportes/ventas', 'App\Http\Controllers\Admin\ReportController@sales')->name('reports.sales');
    Route::get('/reportes/productos', 'App\Http\Controllers\Admin\ReportController@products')->name('reports.products');
    Route::get('/configuracion', 'App\Http\Controllers\Admin\ConfigController@index')->name('configuracion');
});

// API Routes (Optional for AJAX calls)
Route::prefix('api')->middleware('api')->group(function () {
    Route::get('/productos', 'App\Http\Controllers\Api\ProductController@index');
    Route::get('/productos/{id}', 'App\Http\Controllers\Api\ProductController@show');
    Route::get('/categorias', 'App\Http\Controllers\Api\CategoryController@index');
});
