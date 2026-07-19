# 📑 Índice de Archivos - RISITAS

## 📂 Estructura de Directorios

```
RISITAS/
│
├── 📁 app/
│   └── Http/Controllers/          (Vacío - Crear después)
│
├── 📁 resources/
│   ├── views/
│   │   ├── 📁 layouts/
│   │   │   └── app.blade.php      ← Layout principal (todas las páginas)
│   │   │
│   │   ├── 📁 components/
│   │   │   ├── navbar.blade.php   ← Barra de navegación
│   │   │   └── footer.blade.php   ← Pie de página
│   │   │
│   │   ├── 📁 pages/
│   │   │   ├── index.blade.php              ← Página de inicio
│   │   │   ├── productos.blade.php          ← Catálogo de productos
│   │   │   ├── producto-detalle.blade.php   ← Detalle de producto
│   │   │   ├── nosotros.blade.php           ← Página "Sobre Nosotros"
│   │   │   ├── contacto.blade.php           ← Formulario de contacto
│   │   │   ├── blog.blade.php               ← Blog/Noticias
│   │   │   └── checkout.blade.php           ← Proceso de compra
│   │   │
│   │   ├── 📁 auth/
│   │   │   ├── login.blade.php              ← Iniciar sesión
│   │   │   └── register.blade.php           ← Crear cuenta
│   │   │
│   │   ├── 📁 cart/
│   │   │   └── index.blade.php              ← Carrito de compras
│   │   │
│   │   └── 📁 admin/
│   │       └── dashboard.blade.php          ← Panel de administración
│   │
│   ├── 📁 css/
│   │   └── app.css                ← Estilos personalizados
│   │
│   └── 📁 js/
│       └── app.js                 ← JavaScript interactivo
│
├── 📁 database/
│   ├── 📁 migrations/
│   │   ├── 2024_01_01_000001_create_categories_table.php
│   │   ├── 2024_01_01_000002_create_products_table.php
│   │   ├── 2024_01_01_000003_create_orders_table.php
│   │   ├── 2024_01_01_000004_create_order_items_table.php
│   │   ├── 2024_01_01_000005_create_reviews_table.php
│   │   ├── 2024_01_01_000006_create_blog_posts_table.php
│   │   └── 2024_01_01_000007_create_favorites_table.php
│   │
│   └── 📁 seeders/
│       (Crear después para poblar datos de prueba)
│
├── 📁 routes/
│   └── web.php                    ← Rutas web definidas
│
├── 📁 public/
│   └── 📁 images/                 ← Imágenes de la aplicación
│
├── 📁 config/
│   └── (Archivos de configuración Laravel)
│
├── 📄 .env.example                ← Variables de entorno (ejemplo)
├── 📄 package.json                ← Dependencias Node.js
├── 📄 composer.json               ← Dependencias PHP (crear en instalación)
├── 📄 setup.sh                    ← Script de instalación
│
└── 📚 DOCUMENTACIÓN:
    ├── README.md                  ← Documentación técnica principal
    ├── MANUAL_USUARIO.md          ← Manual para clientes y admins
    ├── RESUMEN_DESARROLLO.md      ← Resumen de lo completado
    ├── GUIA_DESARROLLO_BACKEND.md ← Guía para implementar backend
    └── INDICE.md                  ← Este archivo
```

---

## 🎨 Vistas Blade (Blade Templates)

| Vista | Ruta | Descripción |
|-------|------|-------------|
| **app.blade.php** | `layouts/` | Layout base con navbar, footer y CTA |
| **navbar.blade.php** | `components/` | Barra de navegación responsive |
| **footer.blade.php** | `components/` | Pie de página con enlaces |
| **index.blade.php** | `pages/` | Página de inicio con hero section |
| **productos.blade.php** | `pages/` | Catálogo con filtros y búsqueda |
| **producto-detalle.blade.php** | `pages/` | Detalle de producto con reseñas |
| **checkout.blade.php** | `pages/` | Checkout multi-paso |
| **nosotros.blade.php** | `pages/` | Información sobre la empresa |
| **contacto.blade.php** | `pages/` | Formulario de contacto |
| **blog.blade.php** | `pages/` | Blog/Noticias |
| **login.blade.php** | `auth/` | Formulario de login |
| **register.blade.php** | `auth/` | Formulario de registro |
| **index.blade.php** | `cart/` | Carrito de compras |
| **dashboard.blade.php** | `admin/` | Dashboard del administrador |

---

## 🔌 Rutas Web Definidas

```php
// Páginas públicas
GET    /                           → Inicio
GET    /productos                  → Catálogo
GET    /productos/{id}             → Detalle
GET    /blog                        → Blog
GET    /blog/{slug}                → Artículo
GET    /nosotros                   → Sobre nosotros
GET    /contacto                   → Contacto
POST   /enviar-contacto            → Enviar contacto

// Carrito
GET    /carrito                    → Ver carrito
POST   /carrito/agregar            → Agregar item
POST   /carrito/actualizar         → Actualizar item
POST   /carrito/eliminar           → Eliminar item

// Checkout
GET    /checkout                   → Página checkout (auth)
POST   /procesar-compra            → Procesar compra (auth)

// Autenticación
GET    /login                      → Iniciar sesión
POST   /login                      → Procesar login
GET    /registro                   → Registrarse
POST   /registro                   → Procesar registro
POST   /logout                     → Cerrar sesión (auth)

// Usuario
GET    /perfil                     → Mi perfil (auth)
GET    /mis-pedidos                → Mis pedidos (auth)
GET    /mis-pedidos/{id}           → Detalle pedido (auth)

// Admin (auth + admin)
GET    /admin                      → Dashboard
GET    /admin/productos            → Gestionar productos
GET    /admin/categorias           → Gestionar categorías
GET    /admin/pedidos              → Gestionar pedidos
GET    /admin/usuarios             → Gestionar usuarios
GET    /admin/reportes             → Ver reportes
```

---

## 📋 Archivos de Configuración

| Archivo | Descripción |
|---------|-------------|
| **.env.example** | Variables de entorno (copia a .env) |
| **package.json** | Dependencias Node (Tailwind, Vite, etc) |
| **routes/web.php** | Definición de todas las rutas web |
| **resources/css/app.css** | Estilos personalizados |
| **resources/js/app.js** | Lógica JavaScript (carrito, etc) |

---

## 📚 Documentación Incluida

| Archivo | Propósito |
|---------|----------|
| **README.md** | 📖 Documentación técnica completa del proyecto |
| **MANUAL_USUARIO.md** | 👥 Guía de uso para clientes y administradores |
| **RESUMEN_DESARROLLO.md** | ✅ Resumen de lo completado en fase frontend |
| **GUIA_DESARROLLO_BACKEND.md** | 🛠️ Guía para implementar el backend |
| **setup.sh** | 🚀 Script de instalación rápida |

---

## 🗄️ Migraciones de Base de Datos

Las siguientes migraciones están creadas y listas para ejecutar:

```bash
php artisan migrate
```

| Migración | Tabla | Descripción |
|-----------|-------|-------------|
| 000001 | `categories` | Categorías de productos |
| 000002 | `products` | Productos (libros) |
| 000003 | `orders` | Órdenes de compra |
| 000004 | `order_items` | Items de cada orden |
| 000005 | `reviews` | Reseñas de productos |
| 000006 | `blog_posts` | Artículos del blog |
| 000007 | `favorites` | Productos favoritos |

---

## 🎯 Rutas Principales por Funcionalidad

### Cliente
- `/` - Explorar inicio
- `/productos` - Ver catálogo
- `/productos/1` - Ver detalles
- `/carrito` - Gestionar carrito
- `/checkout` - Realizar compra
- `/login` - Iniciar sesión
- `/registro` - Crear cuenta
- `/perfil` - Mi perfil
- `/mis-pedidos` - Ver órdenes

### Información
- `/nosotros` - Sobre la empresa
- `/contacto` - Formulario de contacto
- `/blog` - Blog/Noticias

### Administrador
- `/admin` - Dashboard principal
- `/admin/productos` - CRUD productos
- `/admin/pedidos` - Gestionar órdenes
- `/admin/usuarios` - Gestionar clientes

---

## 🎨 Color Scheme

```
Primario:   #F97316 (Naranja)
Secundario: #FFFFFF (Blanco)
Tertiary:   #F3F4F6 (Gris claro)
Texto:      #1F2937 (Gris oscuro)
```

Se usa Tailwind CSS con clases utility-first:
- `bg-orange-500` para naranja
- `text-white` para blanco
- `bg-gray-50` para gris claro

---

## 📊 Componentes Clave

### Navbar
- ✅ Logo de RISITAS
- ✅ Menú navegación
- ✅ Búsqueda
- ✅ Ícono carrito con contador
- ✅ Menú usuario (auth)
- ✅ Menú mobile responsive

### Footer
- ✅ Información de empresa
- ✅ Enlaces rápidos
- ✅ Categorías
- ✅ Información de contacto
- ✅ Redes sociales
- ✅ Botón scroll to top

### Carrito
- ✅ Lista de items con imágenes
- ✅ Cambio de cantidad
- ✅ Eliminación de items
- ✅ Cálculo de totales
- ✅ Aplicación de descuentos
- ✅ Resumen de pedido

---

## 🚀 Próximos Pasos

1. **Backend (Controllers, Models)**
   - Ver: `GUIA_DESARROLLO_BACKEND.md`

2. **Base de Datos**
   - Ejecutar: `php artisan migrate`
   - Poblar: `php artisan db:seed`

3. **Autenticación**
   - Implementar con Fortify o manual

4. **Pasarelas de Pago**
   - Integrar Culqi, PayPal

5. **Testing**
   - Tests unitarios
   - Tests E2E

6. **Deployment**
   - Configurar servidor
   - SSL/HTTPS
   - Variables de producción

---

## 📞 Contacto RISITAS

- 📧 Email: info@risitas.com
- 📱 WhatsApp: [Configurar]
- ☎️ Teléfono: +51 XXX XXX XXX
- 🏪 Ubicación: Av. Holanda S/N, Catac, Recuay, Áncash

---

## 📈 Estadísticas

- **Vistas Blade:** 14
- **Rutas definidas:** 30+
- **Componentes:** 2 (navbar, footer)
- **Migraciones:** 7
- **Líneas de código:** ~8,000+
- **Documentación:** 4 archivos

---

**Proyecto RISITAS - Frontend v1.0.0**  
Actualizado: Diciembre 2024  
Estado: ✅ Completado y listo para backend
