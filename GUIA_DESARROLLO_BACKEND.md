# 🛠️ Guía de Desarrollo Backend - RISITAS

## Estado Actual
- ✅ Frontend completado y funcional
- ⏳ Backend listo para desarrollo
- 📝 Estructura de rutas definida
- 🗄️ Migraciones de BD creadas

---

## Paso 1: Configuración Inicial de Laravel

### 1.1 Instalar Dependencias
```bash
cd c:\xampp\htdocs\RISITAS
composer install
npm install
```

### 1.2 Configurar Archivo .env
```bash
cp .env.example .env
php artisan key:generate
```

**Variables críticas:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=risitas_db
DB_USERNAME=root
DB_PASSWORD=
```

### 1.3 Crear Base de Datos
```bash
# En MySQL
CREATE DATABASE risitas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 1.4 Ejecutar Migraciones
```bash
php artisan migrate
```

---

## Paso 2: Crear Modelos Eloquent

Crear los modelos que ya tienes rutas definidas:

```bash
# Crear modelos con migration
php artisan make:model Category -m
php artisan make:model Product -m
php artisan make:model Order -m
php artisan make:model OrderItem -m
php artisan make:model Review -m
php artisan make:model BlogPost -m
php artisan make:model Favorite -m
```

**Modelos necesarios:**

### User.php
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role', // 'client' o 'admin'
    ];

    // Relaciones
    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }

    public function favorites() {
        return $this->hasMany(Favorite::class);
    }
}
```

### Category.php
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'image', 'active'];

    public function products() {
        return $this->hasMany(Product::class);
    }
}
```

### Product.php
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'description', 'author', 'isbn',
        'publisher', 'pages', 'publication_year', 'price',
        'cost', 'stock', 'discount_percent', 'image',
        'category_id', 'featured', 'active'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }

    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }

    public function favorites() {
        return $this->hasMany(Favorite::class);
    }

    // Accesor para precio con descuento
    public function getDiscountedPriceAttribute() {
        return $this->price * (1 - $this->discount_percent / 100);
    }
}
```

### Order.php
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'subtotal', 'tax',
        'shipping', 'discount', 'total', 'status',
        'payment_method', 'shipping_address', 'notes'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function items() {
        return $this->hasMany(OrderItem::class);
    }

    // Generar número de orden único
    public static function generateOrderNumber() {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
    }
}
```

---

## Paso 3: Crear Controladores

### PageController.php
```php
<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\BlogPost;

class PageController extends Controller
{
    public function index() {
        $featured_products = Product::where('featured', true)
            ->active()
            ->limit(8)
            ->get();
        
        return view('pages.index', compact('featured_products'));
    }

    public function about() {
        return view('pages.nosotros');
    }

    public function contact() {
        return view('pages.contacto');
    }

    public function sendContact(Request $request) {
        // Validar y guardar contacto
        // Enviar email
    }
}
```

### ProductController.php
```php
<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index() {
        $products = Product::active()
            ->with('category')
            ->paginate(24);

        $categories = Category::all();

        return view('pages.productos', compact('products', 'categories'));
    }

    public function show($id) {
        $product = Product::findOrFail($id);
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();

        return view('pages.producto-detalle', compact('product', 'related'));
    }
}
```

### CartController.php
```php
<?php
namespace App\Http\Controllers;

class CartController extends Controller
{
    public function index() {
        return view('cart.index');
    }

    public function add(Request $request) {
        // Agregar al carrito (session o DB)
    }

    public function update(Request $request) {
        // Actualizar carrito
    }

    public function remove($id) {
        // Eliminar del carrito
    }
}
```

---

## Paso 4: Implementar Autenticación

### Opción A: Laravel Fortify (Recomendado)
```bash
composer require laravel/fortify
php artisan vendor:publish --provider="Laravel\Fortify\FortifyServiceProvider"
```

### Opción B: Implementación Manual
Crear AuthController con login, register, logout

```php
<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors(['email' => 'Credenciales inválidas']);
    }

    public function register(Request $request) {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'client'
        ]);

        return redirect('/login')->with('status', 'Cuenta creada exitosamente');
    }

    public function logout() {
        Auth::logout();
        return redirect('/');
    }
}
```

---

## Paso 5: Sistema de Órdenes

### CheckoutController.php
```php
<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function index() {
        // Obtener carrito de sesión/BD
        return view('pages.checkout');
    }

    public function process(Request $request) {
        // Validar datos
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'payment_method' => 'required|in:card,transfer,cod,paypal'
        ]);

        // Crear orden
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => auth()->id(),
            'subtotal' => 0, // Calcular
            'tax' => 0,      // Calcular
            'total' => 0,    // Calcular
            'status' => 'pending',
            'payment_method' => $validated['payment_method'],
            'shipping_address' => json_encode($validated)
        ]);

        // Agregar items
        foreach (session('cart', []) as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);

            // Actualizar stock
            Product::find($item['id'])->decrement('stock', $item['quantity']);
        }

        // Procesar pago según método
        switch ($validated['payment_method']) {
            case 'card':
                // Integrar Culqi
                break;
            case 'paypal':
                // Integrar PayPal
                break;
            case 'transfer':
                // Enviar datos bancarios
                break;
            case 'cod':
                // Confirmar después
                break;
        }

        return redirect('/pedido-confirmado/' . $order->id);
    }
}
```

---

## Paso 6: Panel Administrativo

### Admin/DashboardController.php
```php
<?php
namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index() {
        $stats = [
            'total_sales' => Order::where('status', 'delivered')
                ->sum('total'),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_customers' => User::where('role', 'client')->count()
        ];

        $recent_orders = Order::latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_orders'));
    }
}
```

---

## Paso 7: Sistema de Emails

### Crear Mailable
```bash
php artisan make:mail OrderConfirmation
```

**app/Mail/OrderConfirmation.php**
```php
<?php
namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;

class OrderConfirmation extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope() {
        return new Envelope(
            subject: 'Confirmación de Pedido #' . $this->order->order_number
        );
    }

    public function content() {
        return new Content(
            view: 'emails.order-confirmation',
            with: ['order' => $this->order]
        );
    }
}
```

---

## Paso 8: Pasarelas de Pago

### Culqi Integration
```bash
composer require culqi/culqi-php
```

### PayPal Integration
```bash
composer require paypaldev/checkout-sdk-php
```

---

## Paso 9: Seeding & Testing

### Crear Seeders
```bash
php artisan make:seeder CategorySeeder
php artisan make:seeder ProductSeeder
php artisan make:seeder UserSeeder
```

### Run Seeds
```bash
php artisan db:seed
```

---

## Checklist de Implementación

- [ ] Configuración de Laravel completada
- [ ] Modelos Eloquent creados
- [ ] Controladores implementados
- [ ] Autenticación funcionando
- [ ] Sistema de carrito integrado
- [ ] Órdenes creándose correctamente
- [ ] Emails enviándose
- [ ] Pasarelas de pago integradas
- [ ] Panel admin funcional
- [ ] Tests realizados
- [ ] Deployment en producción

---

## Recursos Útiles

- [Documentación Laravel](https://laravel.com/docs)
- [Blade Templating](https://laravel.com/docs/blade)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Authentication](https://laravel.com/docs/authentication)
- [API Resources](https://laravel.com/docs/eloquent-resources)

---

**Proyecto RISITAS - Backend Development Guide**
Actualizado: Diciembre 2024
