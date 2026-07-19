# Ejemplos y Comandos Útiles - Módulo de Productos

## Comandos Artisan

### Crear User Admin
```bash
php artisan tinker
>>> $user = User::create([
  'name' => 'Admin User',
  'email' => 'admin@risitas.local',
  'password' => bcrypt('password123'),
  'is_admin' => true
]);
```

### Crear Categoría de Ejemplo
```bash
php artisan tinker
>>> Category::create([
  'name' => 'Ficción',
  'slug' => 'ficcion',
  'description' => 'Novelas y libros de ficción',
  'order' => 1,
  'active' => true
]);
```

### Crear Producto desde Consola
```bash
php artisan tinker
>>> Product::create([
  'title' => 'El Quijote',
  'slug' => 'el-quijote',
  'description' => 'La novela más famosa de la literatura española',
  'price' => 45.00,
  'cost' => 20.00,
  'stock' => 100,
  'category_id' => 1,
  'author' => 'Miguel de Cervantes',
  'isbn' => '978-8490018286',
  'publisher' => 'Planeta',
  'pages' => 1032,
  'publication_year' => 1605,
  'discount_percent' => 10,
  'featured' => true,
  'active' => true
]);
```

### Listar Todos los Productos
```bash
php artisan tinker
>>> Product::all();
>>> Product::with('category')->get();
>>> Product::active()->get();
```

### Buscar Productos
```bash
php artisan tinker
# Por título
>>> Product::where('title', 'like', '%Quijote%')->get();

# Por categoría
>>> Product::where('category_id', 1)->get();

# Sin stock
>>> Product::where('stock', 0)->get();

# Stock bajo
>>> Product::where('stock', '<', 5)->get();
```

### Actualizar Producto
```bash
php artisan tinker
>>> $product = Product::find(1);
>>> $product->update(['price' => 39.99, 'stock' => 50]);
```

### Eliminar Producto (Soft Delete)
```bash
php artisan tinker
>>> $product = Product::find(1);
>>> $product->delete();

# Ver productos eliminados
>>> Product::onlyTrashed()->get();

# Restaurar producto
>>> $product->restore();
```

### Limpiar Proyectos Eliminados (Permanentemente)
```bash
php artisan tinker
>>> Product::onlyTrashed()->forceDelete();
```

## Ejemplos de Queries PHP

### En Controladores o Modelos

```php
// Obtener todos los productos activos con categoría
$products = Product::with('category')
  ->where('active', true)
  ->get();

// Búsqueda combinada
$search = 'Quijote';
$products = Product::where(function($query) use ($search) {
  $query->where('title', 'like', "%$search%")
    ->orWhere('author', 'like', "%$search%")
    ->orWhere('isbn', 'like', "%$search%");
})
->active()
->get();

// Productos destacados
$featured = Product::where('featured', true)
  ->active()
  ->latest()
  ->limit(6)
  ->get();

// Ordenar por precio
$expensive = Product::orderBy('price', 'desc')->limit(10)->get();
$cheap = Product::orderBy('price', 'asc')->limit(10)->get();

// Stock bajo
$lowStock = Product::where('stock', '<', 5)
  ->active()
  ->with('category')
  ->get();

// Productos con descuento
$discounted = Product::where('discount_percent', '>', 0)
  ->active()
  ->get();

// Más vendidos (por vistas)
$popular = Product::orderBy('views', 'desc')
  ->active()
  ->limit(10)
  ->get();

// Por categoría específica
$categoryId = 1;
$products = Product::where('category_id', $categoryId)
  ->active()
  ->with('category')
  ->paginate(24);

// Usar scope
$activeProducts = Product::active()->get();

// Estadísticas
$stats = Product::where('active', true)
  ->selectRaw('COUNT(*) as total, SUM(stock) as total_stock, AVG(price) as avg_price')
  ->first();

// Productos con relación a categoría
$withCategory = Product::has('category')->get();
```

## Migraciones Útiles

### Agregar Campo (si fuera necesario)
```bash
php artisan make:migration add_new_field_to_products_table
```

Luego editar el archivo de migración:
```php
public function up()
{
    Schema::table('products', function (Blueprint $table) {
        $table->string('sku')->nullable()->unique();
    });
}

public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn('sku');
    });
}
```

Ejecutar:
```bash
php artisan migrate
```

### Revert de Migraciones
```bash
# Último batch
php artisan migrate:rollback

# Todo
php artisan migrate:reset

# Fresco (reset + migrate)
php artisan migrate:fresh
```

## Seeders (Datos de Prueba)

### Crear Seeder
```bash
php artisan make:seeder ProductSeeder
```

### ProductSeeder.php
```php
<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $category = Category::first();

        $products = [
            [
                'title' => 'El Quijote',
                'slug' => 'el-quijote',
                'description' => 'La novela más famosa de Cervantes',
                'price' => 45.00,
                'stock' => 100,
                'category_id' => $category->id,
                'author' => 'Miguel de Cervantes',
                'isbn' => '978-8490018286',
            ],
            [
                'title' => 'Cien Años de Soledad',
                'slug' => 'cien-anos-de-soledad',
                'description' => 'Clásico de García Márquez',
                'price' => 38.00,
                'stock' => 75,
                'category_id' => $category->id,
                'author' => 'Gabriel García Márquez',
                'isbn' => '978-8437604947',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
```

### Ejecutar Seeder
```bash
php artisan db:seed --class=ProductSeeder
```

## Métodos del Modelo Product

### Métodos Disponibles

```php
// Obtener categoría del producto
$product->category;

// Verificar si tiene stock
if ($product->stock > 0) { ... }

// Obtener precio con descuento
$discountedPrice = $product->price * (1 - $product->discount_percent / 100);

// Crear slug desde título
use Illuminate\Support\Str;
$slug = Str::slug('El Quijote');  // 'el-quijote'

// Scopes
Product::active()->get();           // Solo activos
Product::where('active', false)->get();  // Solo inactivos

// Soft delete
$product->delete();                 // Marca como eliminado
Product::withTrashed()->get();      // Incluye eliminados
Product::onlyTrashed()->get();      // Solo eliminados
$product->restore();                // Restaurar
$product->forceDelete();            // Eliminar permanentemente
```

## Rutas Útiles

### Generar URLs en Vistas

```blade
<!-- Listar productos -->
<a href="{{ route('admin.productos.index') }}">Listar Productos</a>

<!-- Crear nuevo -->
<a href="{{ route('admin.productos.create') }}">Nuevo Producto</a>

<!-- Ver producto -->
<a href="{{ route('admin.productos.show', $product) }}">Ver</a>

<!-- Editar producto -->
<a href="{{ route('admin.productos.edit', $product) }}">Editar</a>

<!-- Formulario eliminar -->
<form action="{{ route('admin.productos.destroy', $product) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Eliminar</button>
</form>

<!-- Frontend público -->
<a href="{{ route('productos') }}">Ver Catálogo</a>
<a href="{{ route('producto.show', $product->id) }}">Detalles</a>
```

## Logs y Debugging

### Ver Logs
```bash
tail -f storage/logs/laravel.log

# En Windows (PowerShell)
Get-Content storage/logs/laravel.log -Tail 50 -Wait
```

### Debugging en Controlador

```php
// Registrar en log
\Log::info('Producto creado', ['id' => $product->id]);
\Log::error('Error al guardar producto', ['error' => $exception->getMessage()]);

// Usar dd() para debug
dd($product);
dd($request->all());

// Usar ray() si está instalado
ray('Producto', $product);
```

## Exportar e Importar Datos

### Exportar a CSV
```php
// Ejemplo en controlador
$products = Product::with('category')->get();

$csvData = "Title,Price,Stock,Category,Author\n";
foreach ($products as $p) {
    $csvData .= "\"{$p->title}\",{$p->price},{$p->stock},{$p->category->name},{$p->author}\n";
}

return response($csvData, 200)
    ->header('Content-Type', 'text/csv')
    ->header('Content-Disposition', 'attachment; filename="products.csv"');
```

### Importar desde CSV
```php
if ($request->hasFile('csv')) {
    $file = $request->file('csv');
    $rows = file($file->getPathname());
    
    foreach ($rows as $row) {
        $data = str_getcsv($row);
        Product::create([
            'title' => $data[0],
            'price' => $data[1],
            'stock' => $data[2],
            'category_id' => $data[3],
            // ...
        ]);
    }
}
```

## Performance

### Optimizaciones

```php
// Evitar N+1 queries: usar with()
$products = Product::with('category')->get();  // ✅ Bien
// vs
$products = Product::all();
foreach ($products as $p) $p->category;  // ❌ Malo

// Paginar en lugar de cargar todo
$products = Product::paginate(15);  // ✅ Bien
// vs
$products = Product::all();  // ❌ Carga todo

// Seleccionar solo columnas necesarias
$products = Product::select('id', 'title', 'price')->get();  // ✅ Bien

// Cachear consultas frecuentes
$popular = Cache::remember('popular_products', 3600, function() {
    return Product::orderBy('views', 'desc')->limit(10)->get();
});
```

---

**Última actualización:** 2026-06-30
