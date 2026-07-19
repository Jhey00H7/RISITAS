# MIGRACIÓN RISITAS A LARAVEL 15 + MYSQL + TAILWIND

## Objetivo
Reconstruir RISITAS como una aplicación real con:
- Frontend y backend unificados en Laravel
- Base de datos MySQL
- Auth completa
- Panel administrativo
- UI renovada para casi todo el sitio
- Login conservado en estilo actual, porque ya está bien
- Integración de APIs gratuitas para enriquecer contenido e imágenes

---

## Estado actual detectado
Lo que existe hoy en esta carpeta es principalmente:
- Vistas HTML y Blade sueltas
- Rutas apuntando a controladores que no existen
- No hay `composer.json` real visible
- No hay `app/Models` funcional
- No hay backend Laravel ejecutable en este entorno
- No hay PHP/Composer disponibles en PATH desde esta terminal

Conclusión:
- La app aún no está lista como Laravel real
- Sí se puede convertir, pero hay que construir la base completa

---

## Propuesta de enfoque
Voy a combinar las dos ideas que pediste:

### Opción A
Dejar todo el plan y la estructura lista para que puedas ejecutarlo localmente.

### Opción B
Armar el proyecto Laravel desde cero dentro de esta carpeta, pero de forma guiada y estructurada.

Eso significa:
1. Definir la arquitectura exacta
2. Crear la estructura de Laravel
3. Preparar migraciones, modelos, controladores y rutas
4. Diseñar una UI nueva para todo el sitio excepto login
5. Integrar APIs gratuitas
6. Sembrar datos realistas con imágenes y usuarios demo

---

## Stack propuesto
- Laravel 15
- PHP 8.3+ recomendado
- MySQL 8
- Tailwind CSS 5 si el entorno lo soporta; si no, la versión estable más compatible
- Blade
- Alpine.js para interacciones simples
- Vite para assets
- Font Awesome o íconos SVG
- Seeders y Factories para datos demo

---

## Estructura objetivo del proyecto

```txt
RISITAS/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── PageController.php
│   │   │   ├── ProductController.php
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── BlogController.php
│   │   │   ├── ContactController.php
│   │   │   ├── UserController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── ProductController.php
│   │   │       ├── CategoryController.php
│   │   │       ├── OrderController.php
│   │   │       └── UserController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Review.php
│   │   ├── BlogPost.php
│   │   ├── Favorite.php
│   │   └── ContactMessage.php
│   └── Services/
│       ├── CartService.php
│       ├── ImageService.php
│       ├── ProductRecommendationService.php
│       └── ApiService.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── components/
│   │   ├── auth/
│   │   ├── pages/
│   │   ├── admin/
│   │   ├── cart/
│   │   └── emails/
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php
│   └── api.php
├── public/
└── .env
```

---

## Tablas MySQL necesarias

### 1. users
Campos sugeridos:
- id
- name
- email
- email_verified_at
- password
- phone
- role (`client`, `admin`, `staff`)
- avatar
- status
- remember_token
- timestamps

### 2. categories
- id
- name
- slug
- description
- image
- active
- timestamps

### 3. products
- id
- category_id
- name
- slug
- description
- author
- isbn
- price
- sale_price
- stock
- image
- featured
- active
- timestamps

### 4. orders
- id
- user_id
- order_number
- status
- subtotal
- tax
- shipping
- total
- payment_method
- shipping_address
- notes
- timestamps

### 5. order_items
- id
- order_id
- product_id
- quantity
- unit_price
- timestamps

### 6. reviews
- id
- user_id
- product_id
- rating
- comment
- active
- timestamps

### 7. blog_posts
- id
- title
- slug
- excerpt
- content
- image
- category
- active
- timestamps

### 8. favorites
- id
- user_id
- product_id
- timestamps

### 9. contact_messages
- id
- name
- email
- phone
- subject
- message
- status
- timestamps

---

## Roles de usuario
Quiero que el sistema use al menos estos tipos:

### Client
- Compra productos
- Guarda favoritos
- Revisa pedidos
- Deja reseñas

### Admin
- Gestiona productos
- Gestiona categorías
- Revisa pedidos
- Ve reportes
- Gestiona usuarios

### Staff
- Ve pedidos
- Atiende consultas
- Actualiza estados básicos

---

## API gratuitas sugeridas

### 1. Imágenes de productos
Opciones:
- Unsplash Source
- Pexels API
- Picsum Photos para placeholders avanzados

Uso:
- Mostrar portadas diferentes para libros, cuadernos, mochilas, útiles y papelería

### 2. Autenticación social demo
Si no se integra OAuth completo:
- Google Fonts / avatars
- avatars gratuitos para perfiles demo
- badges visuales y perfiles mock

### 3. Libros y contenido
- Open Library API
- Google Books API
- Gutendex API para libros clásicos

Uso:
- obtener autores
- portadas
- descripciones
- categorías sugeridas

### 4. Datos adicionales
- REST Countries API si quieres datos geográficos
- Open-Meteo para clima local en la portada
- Quotable API para frases o recomendaciones

---

## Diseño visual propuesto

### Login
- Se queda como está, solo afinado
- Limpio
- Claro
- Muy legible
- Sin sobrecargarlo

### Resto del sitio
Quiero rediseñarlo con una identidad más potente:
- más brutalista/cartoon elegante
- colores sólidos
- tarjetas con presencia
- más contraste
- botones más fuertes
- secciones más memorables
- imágenes grandes
- estados de usuario visibles
- mejor jerarquía visual

### Páginas a rediseñar
- Home
- Catálogo
- Detalle de producto
- Carrito
- Checkout
- Blog
- Nosotros
- Contacto
- Perfil
- Admin dashboard

---

## Funciones sorprendentes a implementar

### Home
- héroe fuerte con CTA
- carrusel o bloque destacado
- productos recomendados
- categorías visuales
- sección de confianza
- métricas de la librería
- productos con imagen real

### Catálogo
- filtros reales por:
  - categoría
  - precio
  - autor
  - stock
  - popularidad
- ordenamiento
- paginación
- vista grid/lista

### Producto
- imagen principal
- galería
- productos relacionados
- reseñas
- stock visible
- botón agregar al carrito
- recomendaciones automáticas

### Carrito
- persistencia real
- ajuste de cantidades
- totales automáticos
- cupón de descuento
- checkout más claro

### Checkout
- dirección
- envío
- método de pago
- resumen visual
- seguridad visible

### Admin
- panel con estadísticas
- pedidos recientes
- usuarios
- productos más vendidos
- alerta de stock bajo
- gestión rápida

---

## Rutas sugeridas

### Públicas
- `/`
- `/productos`
- `/productos/{slug}`
- `/blog`
- `/blog/{slug}`
- `/nosotros`
- `/contacto`
- `/login`
- `/registro`

### Auth
- `/perfil`
- `/mis-pedidos`
- `/favoritos`
- `/logout`

### Checkout
- `/carrito`
- `/checkout`
- `/pedido-confirmado/{id}`

### Admin
- `/admin`
- `/admin/productos`
- `/admin/categorias`
- `/admin/pedidos`
- `/admin/usuarios`
- `/admin/reportes`

---

## Controladores que deben existir
- AuthController
- PageController
- ProductController
- CartController
- CheckoutController
- BlogController
- ContactController
- UserController
- Admin/DashboardController
- Admin/ProductController
- Admin/CategoryController
- Admin/OrderController
- Admin/UserController

---

## Modelos que deben existir
- User
- Category
- Product
- Order
- OrderItem
- Review
- BlogPost
- Favorite
- ContactMessage

---

## Seeders recomendados
- UserSeeder
- CategorySeeder
- ProductSeeder
- BlogPostSeeder
- ReviewSeeder
- OrderSeeder

---

## Datos demo que conviene sembrar
### Usuarios
- 1 admin
- 2 staff
- 8 clientes

### Productos
- libros escolares
- cuadernos
- mochilas
- resaltadores
- diccionarios
- cuentos infantiles
- material didáctico
- papelería premium

### Categorías
- Escolares
- Literatura
- Infantiles
- Oficina
- Didáctico
- Tecnología educativa

---

## Plan de ejecución recomendado

### Fase 1
- crear proyecto Laravel real
- configurar MySQL
- definir `.env`
- instalar auth

### Fase 2
- crear migraciones
- crear modelos
- poblar seeders
- validar relaciones

### Fase 3
- construir páginas públicas
- rediseñar catálogo y home
- integrar componentes

### Fase 4
- login, registro, perfil
- roles y middleware
- checkout real

### Fase 5
- admin dashboard
- CRUDs
- reportes

### Fase 6
- APIs gratuitas
- imágenes reales
- datos dinámicos

### Fase 7
- pruebas
- build
- verificación final

---

## Comandos que se usarían localmente

```bash
composer create-project laravel/laravel risitas
cd risitas
php artisan key:generate
php artisan make:model Product -m
php artisan make:model Category -m
php artisan make:model Order -m
php artisan make:model OrderItem -m
php artisan make:model Review -m
php artisan make:model BlogPost -m
php artisan make:model Favorite -m
php artisan make:model ContactMessage -m
php artisan migrate
php artisan db:seed
npm install
npm run build
php artisan serve
```

---

## Qué falta para ejecutarlo de verdad en este entorno
Hace falta que exista:
- PHP en PATH o la ruta exacta al `php.exe`
- Composer disponible
- un `composer.json` real de Laravel o un proyecto Laravel creado
- acceso a MySQL
- permiso para escribir la nueva estructura completa

---

## Resultado esperado
Al terminar, RISITAS debería quedar como:
- tienda web real en Laravel
- con base de datos MySQL
- login funcional
- diseño moderno y más impactante
- productos con imágenes reales
- usuarios demo con roles
- panel admin
- mejor experiencia para clientes y administración

---

## Siguiente paso ideal
Si quieres, el siguiente movimiento lógico es:
1. crear la estructura Laravel base,
2. definir migraciones,
3. armar modelos y relaciones,
4. y luego rediseñar home/productos/admin con el nuevo estilo.
