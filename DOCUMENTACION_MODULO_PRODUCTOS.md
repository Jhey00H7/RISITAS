# Módulo de Gestión de Productos - RISITAS Librería

## Descripción General

El módulo de gestión de productos es un sistema CRUD completo implementado en Laravel que permite a los administradores gestionar el inventario de productos de la librería RISITAS. Incluye funcionalidades para:

- ✅ Listar todos los productos
- ✅ Crear nuevos productos
- ✅ Editar productos existentes
- ✅ Eliminar productos
- ✅ Filtrar y buscar productos
- ✅ Gestionar imágenes de productos
- ✅ Controlar stock e inventario
- ✅ Gestionar precios y descuentos

## Estructura de Archivos

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   └── ProductController.php         # Controlador CRUD de productos
│   │   └── ProductController.php            # Controlador frontend de productos
│   ├── Middleware/
│   │   └── AdminMiddleware.php              # Protege rutas admin
│   └── Kernel.php
├── Models/
│   ├── Product.php                          # Modelo de productos
│   └── Category.php                         # Modelo de categorías

database/
├── migrations/
│   ├── 2024_01_01_000001_create_categories_table.php
│   └── 2024_01_01_000002_create_products_table.php

resources/
├── views/
│   ├── admin/
│   │   └── products/
│   │       ├── index.blade.php              # Listado de productos
│   │       ├── create.blade.php             # Formulario para crear
│   │       ├── edit.blade.php               # Formulario para editar
│   │       └── show.blade.php               # Vista detallada del producto
│   └── layouts/
│       └── app.blade.php                    # Layout principal

routes/
└── web.php                                  # Definición de rutas
```

## Base de Datos

### Tabla `products`

```sql
CREATE TABLE products (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT NULL,
    long_description TEXT NULL,
    author VARCHAR(255) NULL,
    isbn VARCHAR(255) UNIQUE NULL,
    publisher VARCHAR(255) NULL,
    pages INT NULL,
    publication_year YEAR NULL,
    price DECIMAL(10, 2) NOT NULL,
    cost DECIMAL(10, 2) NULL,
    stock INT DEFAULT 0 NOT NULL,
    discount_percent INT DEFAULT 0,
    image VARCHAR(255) NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    views INT DEFAULT 0,
    rating DECIMAL(3, 2) DEFAULT 0,
    featured BOOLEAN DEFAULT false,
    active BOOLEAN DEFAULT true,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP NULL (soft deletes),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX (slug, category_id, active)
);
```

### Campos del Producto

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `title` | String (255) | Nombre del producto (requerido) |
| `slug` | String (255) | URL amigable (autogenerado desde title) |
| `description` | Text | Descripción corta del producto |
| `long_description` | Text | Descripción completa/detallada |
| `author` | String (255) | Autor del libro |
| `isbn` | String (255) | Identificador único ISBN |
| `publisher` | String (255) | Casa editorial |
| `pages` | Integer | Número de páginas |
| `publication_year` | Year | Año de publicación |
| `price` | Decimal(10,2) | Precio de venta (requerido) |
| `cost` | Decimal(10,2) | Costo del producto |
| `stock` | Integer | Cantidad disponible (requerido, mín. 0) |
| `discount_percent` | Integer | Porcentaje de descuento (0-100) |
| `image` | String (255) | Ruta de la imagen del producto |
| `category_id` | BIGINT | ID de la categoría (requerido) |
| `views` | Integer | Contador de vistas |
| `rating` | Decimal(3,2) | Calificación del producto (0-5) |
| `featured` | Boolean | Si es producto destacado |
| `active` | Boolean | Si el producto está activo/visible |

## Rutas

### Rutas de Administración (Protegidas)

```
GET    /admin/productos              → ProductController@index     (Listar)
GET    /admin/productos/create       → ProductController@create    (Formulario crear)
POST   /admin/productos              → ProductController@store     (Guardar)
GET    /admin/productos/{id}         → ProductController@show      (Ver detalles)
GET    /admin/productos/{id}/edit    → ProductController@edit      (Formulario editar)
PUT    /admin/productos/{id}         → ProductController@update    (Actualizar)
DELETE /admin/productos/{id}         → ProductController@destroy   (Eliminar)
```

### Rutas de Tienda (Públicas)

```
GET    /productos                    → ProductController@index     (Listar con filtros)
GET    /productos/{id}               → ProductController@show      (Detalle del producto)
```

## Controlador Admin ProductController

### Métodos Disponibles

#### `index(Request $request)` - Listar Productos
Muestra un listado paginado (15 por página) de todos los productos con opciones de:
- Búsqueda por título, ISBN, descripción
- Filtro por categoría
- Ordenamiento (más recientes, más antiguos, título, precio, stock)
- Paginación

**Vista:** `admin.products.index`

#### `create()` - Mostrar Formulario de Creación
Muestra el formulario para crear un nuevo producto con todos los campos necesarios.

**Vista:** `admin.products.create`

#### `store(Request $request)` - Guardar Nuevo Producto
Valida y guarda un nuevo producto en la base de datos.

**Validaciones:**
- `title`: requerido, string, máx 255 caracteres
- `description`: opcional, string, máx 1000 caracteres
- `long_description`: opcional, string
- `price`: requerido, numérico, mín 0
- `cost`: opcional, numérico, mín 0
- `stock`: requerido, entero, mín 0
- `category_id`: requerido, debe existir en tabla categories
- `image`: opcional, imagen, máx 2MB (JPEG, PNG, GIF)
- `author`: opcional, string, máx 255 caracteres
- `isbn`: opcional, string, único
- `publisher`: opcional, string, máx 255 caracteres
- `pages`: opcional, entero, mín 1
- `publication_year`: opcional, 4 dígitos
- `discount_percent`: opcional, entero, 0-100
- `featured`: opcional, boolean
- `active`: opcional, boolean

**Funcionalidades:**
- Carga la imagen en `storage/products/`
- Genera automáticamente el slug desde el título
- Redirige a listado con mensaje de éxito

#### `show(Product $producto)` - Ver Detalles
Muestra una vista detallada del producto con toda la información.

**Vista:** `admin.products.show`

#### `edit(Product $producto)` - Mostrar Formulario de Edición
Muestra el formulario para editar un producto existente.

**Vista:** `admin.products.edit`

#### `update(Request $request, Product $producto)` - Actualizar Producto
Valida y actualiza los datos del producto.

**Funcionalidades:**
- Los ISBN deben ser únicos (excepto el del producto actual)
- Maneja la eliminación de imagen anterior si se carga una nueva
- Actualiza el slug si el título cambió
- Redirige a listado con mensaje de éxito

#### `destroy(Product $producto)` - Eliminar Producto
Elimina un producto y su imagen asociada (si existe).

**Nota:** Usa soft deletes, el producto no se elimina permanentemente de la BD.

**Redirige a:** Listado con mensaje de éxito

## Vistas Blade

### 1. `admin/products/index.blade.php` - Listado de Productos

**Características:**
- Tabla responsiva con paginación
- Búsqueda en tiempo real
- Filtros por categoría y ordenamiento
- Muestra miniatura de imagen, título, categoría, precio y stock
- Indicadores de disponibilidad (verde si hay stock, rojo si no)
- Acciones: Ver, Editar, Eliminar
- Botón flotante para crear nuevo producto
- Mensaje de éxito si se completa una acción

**Elementos de la tabla:**
- Imagen del producto (o icono de imagen si no tiene)
- Título del producto
- Categoría
- Precio
- Stock disponible (con codificación de colores)
- Estado (Activo/Inactivo)
- Acciones (Ver, Editar, Eliminar)

### 2. `admin/products/create.blade.php` - Crear Producto

**Secciones:**
1. **Información Básica**
   - Título (requerido)
   - Descripción corta
   - Descripción completa

2. **Precios e Inventario**
   - Precio de venta (requerido)
   - Costo
   - Stock (requerido)
   - Porcentaje de descuento

3. **Información del Libro**
   - Autor
   - ISBN
   - Editorial
   - Año de publicación
   - Páginas

4. **Sidebar:**
   - Selector de categoría (requerido)
   - Subida de imagen con vista previa
   - Checkboxes: Activo, Destacado

**Validaciones en Frontend:** HTML5
**Validaciones en Backend:** PHP/Laravel

### 3. `admin/products/edit.blade.php` - Editar Producto

Idéntico al formulario de creación pero:
- Precargado con los datos del producto actual
- Opción de cambiar imagen (mantiene la actual si no se carga nueva)
- Muestra información de auditoría (fechas de creación/actualización)
- Aviso sobre eliminación lógica si aplica

### 4. `admin/products/show.blade.php` - Ver Detalles

**Secciones:**
1. **Imagen Grande** - Vista previa de la imagen del producto
2. **Descripción** - Descripción corta y completa
3. **Información del Libro** - Datos bibliográficos
4. **Sidebar:**
   - Precios (venta, costo, margen)
   - Stock disponible con indicadores
   - Categoría
   - Estado (Activo/Inactivo/Destacado)
   - Estadísticas (vistas, calificación)
   - Información de auditoría

**Botones de Acción:**
- Editar (amarillo)
- Volver (gris)

## Seguridad

### Middleware `AdminMiddleware`

Verifica que:
1. El usuario esté autenticado
2. El usuario tenga `is_admin = true` en su registro

Si no cumple, redirige a la página de inicio.

### Validación de Autorización

Implementada en el controlador para asegurar que solo administradores puedan:
- Crear productos
- Editar productos
- Eliminar productos
- Acceder al panel de admin

### CSRF Protection

Todos los formularios incluyen token CSRF (`@csrf`).

## Uso

### Acceder al Panel de Productos

1. Iniciar sesión como administrador
2. Navegar a `/admin/productos`

### Crear Nuevo Producto

1. Click en "+ Nuevo Producto"
2. Completar formulario con todos los campos requeridos
3. Subir imagen (opcional)
4. Click en "Crear Producto"

### Buscar y Filtrar Productos

1. En el listado, usar:
   - Campo de búsqueda (título, ISBN, descripción)
   - Selector de categoría
   - Selector de ordenamiento
2. Click en "Filtrar"
3. Para limpiar filtros, click en "Limpiar"

### Editar Producto

1. En el listado, click en ✏️ (icono de lápiz)
2. Modificar los datos necesarios
3. Click en "Guardar Cambios"

### Ver Detalles de Producto

1. En el listado, click en 👁️ (icono de ojo)
2. Ver información completa del producto
3. Click en "Editar" o "Volver"

### Eliminar Producto

1. En el listado, click en 🗑️ (icono de basurero)
2. Confirmar en el cuadro de diálogo
3. Producto se marca como eliminado (soft delete)

## Gestión de Imágenes

### Rutas de Almacenamiento

Las imágenes se guardan en: `storage/app/public/products/`

### Nombres de Archivo

Formato: `{timestamp}_{slug-producto}.{extensión}`

Ejemplo: `1719763200_don-quixote.jpg`

### Acceso a las Imágenes

En las vistas: `asset('storage/' . $product->image)`

### Requisitos

- Máximo 2MB
- Formatos: JPEG, PNG, GIF
- Se puede cambiar en validación del controlador

## Características Avanzadas

### Campos Especiales

#### Slug
- Autogenerado desde el título
- Se actualiza automáticamente si el título cambia
- URL amigable en formato: `don-quixote`

#### ISBN
- Campo único (no puede repetirse)
- Se valida para no duplicarse al editar

#### Soft Deletes
- Los productos eliminados se marcan como eliminados pero permanecen en BD
- Implementado en modelo Product

#### Stock
- Indicador visual: Verde (hay stock) / Rojo (sin stock)
- Alerta si stock < 5
- Se puede filtrar en el listado frontend

#### Precios y Márgenes
- Cálculo automático de margen en vista detallada
- Descuentos: Se muestra precio con descuento

### Integraciones

#### Con Categorías
- Cada producto debe tener una categoría
- Se valida que la categoría exista
- Se cascada al eliminar categoría

#### Con Frontend
- Los productos activos se muestran en tienda
- Los productos destacados aparecen en inicio
- Filtros disponibles en tienda: categoría, precio, disponibilidad

## Mejoras Futuras Sugeridas

- [ ] Importación masiva de productos (CSV/Excel)
- [ ] Exportación de productos (CSV/Excel)
- [ ] Galería múltiple de imágenes por producto
- [ ] Historial de cambios en productos
- [ ] Notificaciones de stock bajo
- [ ] Gestión de variantes de productos
- [ ] API REST para integraciones
- [ ] Búsqueda avanzada/elasticsearch
- [ ] Duplicar producto (copiar con datos)
- [ ] Importación de datos desde proveedores

## Troubleshooting

### Las imágenes no se cargan

**Solución:**
```bash
cd c:/xampp/htdocs/RISITAS
php artisan storage:link
```

Esto crea un enlace simbólico desde `public/storage` a `storage/app/public`.

### Error "No autorizado"

**Causa:** Usuario no tiene `is_admin = true`

**Solución:** 
```bash
# En la BD, ejecutar:
UPDATE users SET is_admin = 1 WHERE email = 'admin@example.com';
```

### Error de validación CSRF

**Causa:** Token CSRF expirado o no incluido

**Solución:** Asegurar que `@csrf` esté presente en todos los formularios (ya está incluido).

### Problema al cargar imágenes

**Causa:** Permisos de directorio insuficientes

**Solución:**
```bash
chmod -R 755 storage/
chmod -R 755 public/storage
```

## Ejemplos de Uso

### Crear producto desde código

```php
$product = Product::create([
    'title' => 'Don Quixote',
    'slug' => 'don-quixote',
    'description' => 'Classic novel',
    'price' => 29.99,
    'stock' => 100,
    'category_id' => 1,
    'active' => true,
]);
```

### Buscar productos

```php
// Por título
$products = Product::where('title', 'like', '%Don%')->get();

// Activos solamente
$products = Product::active()->get();

// Con categoría
$products = Product::with('category')->get();

// Stock bajo
$products = Product::where('stock', '<', 5)->get();
```

### Actualizar producto

```php
$product = Product::find(1);
$product->update([
    'price' => 24.99,
    'stock' => 50,
]);
```

## Documentación Adicional

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com)
- [Blade Templating](https://laravel.com/docs/blade)

---

**Última actualización:** 2026-06-30
**Versión:** 1.0
