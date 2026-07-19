# 📚 RISITAS - Plataforma Web para Librería

Una plataforma web completa, moderna y profesional para la librería **RISITAS** ubicada en Catac, Recuay, Áncash, Perú.

## 📋 Descripción

RISITAS es una librería dedicada a brindar productos educativos de calidad (libros, material educativo, artículos de papelería y material didáctico) con un servicio cercano y comprometido con la educación.

**Fundación:** 07 de enero de 2024  
**Ubicación:** Av. Holanda S/N, Catac, Recuay, Áncash, Perú  
**Representante:** Anggie Gabriel León

## 🎯 Características Principales

### Para Clientes
- ✅ Catálogo completo de productos con filtros avanzados (categoría, precio, disponibilidad)
- ✅ Búsqueda por título, autor, categoría, ISBN
- ✅ Carrito de compras dinámico
- ✅ Múltiples opciones de pago (tarjeta, transferencia, PayPal, contraentrega)
- ✅ Sistema de usuarios con registro e inicio de sesión
- ✅ Historial de compras
- ✅ Reseñas y calificaciones de productos
- ✅ Newsletter y promociones
- ✅ Blog con recomendaciones de lectura

### Para Administradores
- ✅ Panel de administración intuitivo
- ✅ CRUD completo de productos, categorías, usuarios
- ✅ Gestión de pedidos (cambio de estado)
- ✅ Control de inventario automático
- ✅ Reportes de ventas
- ✅ Estadísticas en tiempo real

## 🛠️ Tech Stack

### Frontend
- **HTML5, CSS3, JavaScript (ES6+)**
- **Tailwind CSS** - Framework de utilidades CSS
- **Blade Templates** - Templating engine de Laravel
- **Font Awesome Icons** - Iconografía
- **Alpine.js** (opcional) - Interactividad ligera

### Backend
- **Laravel 11** (Latest stable version)
- **PHP 8.1+**
- **MySQL 8.0+**

### Otros
- **Composer** - Gestor de dependencias de PHP
- **npm** - Gestor de paquetes (para Tailwind y Vite)

## 📦 Instalación

### Prerrequisitos
- PHP 8.1 o superior
- MySQL 8.0 o superior
- Composer
- Node.js 16+
- Git

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone <url-del-repositorio>
cd RISITAS
```

2. **Instalar dependencias de PHP**
```bash
composer install
```

3. **Instalar dependencias de Node.js**
```bash
npm install
```

4. **Configurar el archivo .env**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurar la base de datos**
```bash
# Editar .env y establecer las credenciales de BD
DB_DATABASE=risitas_db
DB_USERNAME=root
DB_PASSWORD=
```

6. **Ejecutar migraciones**
```bash
php artisan migrate
```

7. **Poblar la base de datos con datos de prueba (seeders)**
```bash
php artisan db:seed
```

8. **Construir assets (CSS y JS)**
```bash
npm run build
```

9. **Iniciar el servidor de desarrollo**
```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

## 📂 Estructura del Proyecto

```
RISITAS/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Controladores principales
│   │   └── Middleware/       # Middlewares personalizados
│   ├── Models/               # Modelos de Eloquent
│   └── Services/             # Servicios de negocio
├── resources/
│   ├── views/
│   │   ├── layouts/          # Layouts base
│   │   ├── pages/            # Páginas principales
│   │   ├── components/       # Componentes reutilizables
│   │   ├── auth/             # Vistas de autenticación
│   │   ├── admin/            # Panel de administración
│   │   └── cart/             # Vistas del carrito
│   ├── css/
│   │   └── app.css           # Estilos personalizados
│   └── js/
│       └── app.js            # JavaScript principal
├── database/
│   ├── migrations/           # Migraciones de BD
│   ├── seeders/              # Seeders para datos de prueba
│   └── factories/            # Factories para datos aleatorios
├── routes/
│   └── web.php              # Rutas web
├── public/
│   ├── css/                 # CSS compilado
│   ├── js/                  # JS compilado
│   └── images/              # Imágenes
├── config/
│   └── app.php              # Configuración de aplicación
├── .env.example             # Variables de entorno ejemplo
├── package.json             # Dependencias de Node
└── composer.json            # Dependencias de PHP
```

## 🗄️ Modelos de Base de Datos

### Tablas principales
- `users` - Usuarios (clientes y administradores)
- `products` - Productos (libros, artículos)
- `categories` - Categorías de productos
- `orders` - Pedidos de compra
- `order_items` - Items de cada pedido
- `reviews` - Reseñas de productos
- `favorites` - Productos favoritos
- `blog_posts` - Artículos del blog

## 🔐 Seguridad

- ✅ Autenticación con Laravel Sanctum
- ✅ Protección CSRF en formularios
- ✅ Cifrado de contraseñas (bcrypt)
- ✅ Validación de entrada en servidor
- ✅ HTTPS en producción (recomendado)
- ✅ Rate limiting en rutas sensibles

## 📧 Correo Electrónico

La aplicación envía notificaciones por correo en:
- Confirmación de registro
- Confirmación de pedido
- Cambios de estado de pedido
- Newsletter
- Formulario de contacto

**Configurar en .env:**
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=tu_email
MAIL_PASSWORD=tu_contraseña
```

## 💳 Pasarelas de Pago (Opcional)

### Culqi
```
CULQI_PUBLIC_KEY=pk_live_xxx
CULQI_SECRET_KEY=sk_live_xxx
```

### PayPal
```
PAYPAL_MODE=production
PAYPAL_CLIENT_ID=xxx
PAYPAL_SECRET=xxx
```

## 🚀 Despliegue

### En DigitalOcean
1. Crear un droplet con Ubuntu 22.04
2. Instalar LAMP stack
3. Clonar repositorio
4. Configurar certificado SSL
5. Configurar Nginx como reverse proxy

### En AWS
1. Crear instancia EC2 (t3.micro)
2. Configurar security groups
3. Instalar dependencias
4. Desplegar aplicación
5. Configurar RDS para MySQL

### En Heroku/Railway/Render
1. Conectar repositorio de GitHub
2. Configurar variables de entorno
3. Ejecutar migraciones automáticamente
4. Deploy

## 📝 Rutas Principales

| Ruta | Descripción |
|------|-------------|
| `/` | Página de inicio |
| `/productos` | Catálogo de productos |
| `/productos/{id}` | Detalle de producto |
| `/carrito` | Carrito de compras |
| `/checkout` | Proceso de compra |
| `/login` | Iniciar sesión |
| `/registro` | Crear cuenta |
| `/perfil` | Perfil de usuario |
| `/mis-pedidos` | Historial de pedidos |
| `/blog` | Blog/Noticias |
| `/contacto` | Formulario de contacto |
| `/admin` | Panel de administración |
| `/admin/productos` | Gestión de productos |
| `/admin/pedidos` | Gestión de pedidos |

## 🎨 Personalización

### Colores
Los colores principales están definidos en `resources/css/app.css`:
```css
--color-primary: #F97316      /* Naranja */
--color-secondary: #FFFFFF   /* Blanco */
--color-tertiary: #F3F4F6    /* Gris claro */
```

### Logo e Imagen de Marca
Reemplazar en:
- `public/images/logo.png`
- `public/images/favicon.ico`

## 📞 Soporte y Contacto

**Email:** info@risitas.com  
**Teléfono:** +51 XXX XXX XXX  
**WhatsApp:** [Link de WhatsApp]  
**Ubicación:** Av. Holanda S/N, Catac, Recuay, Áncash, Perú

## 📄 Licencia

Este proyecto es propietario de RISITAS. Todos los derechos reservados.

## 🤝 Contribución

Para contribuir al proyecto, por favor:
1. Fork el repositorio
2. Crear una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abrir un Pull Request

## 📊 Progreso de Desarrollo

- [x] Estructura base del proyecto
- [x] Vistas del frontend
- [x] Componentes reutilizables
- [x] Estilos con Tailwind CSS
- [ ] Modelos y migraciones de base de datos
- [ ] Controladores y lógica de negocio
- [ ] Sistema de autenticación
- [ ] Carrito de compras funcional
- [ ] Pasarelas de pago
- [ ] Sistema de órdenes
- [ ] Panel de administración completamente funcional
- [ ] Notificaciones por correo
- [ ] Pruebas unitarias
- [ ] Documentación API
- [ ] Despliegue en producción

## 📚 Recursos Útiles

- [Documentación de Laravel](https://laravel.com/docs)
- [Documentación de Tailwind CSS](https://tailwindcss.com/docs)
- [Guía de Blade](https://laravel.com/docs/blade)
- [MySQL Documentation](https://dev.mysql.com/doc/)

## 🎓 Autor/es

- **Anggie Gabriel León** - Administradora de RISITAS
- Equipo de Desarrollo

---

**Última actualización:** Diciembre 2024  
**Versión:** 1.0.0-beta
