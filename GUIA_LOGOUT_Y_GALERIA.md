# 🎯 GUÍA: LOGOUT CON ALERTA + GALERÍA DE IMÁGENES

## 📌 ÍNDICE
1. [Logout con Confirmación](#logout-con-confirmación)
2. [Galería de Imágenes - GLightbox](#galería-de-imágenes---glightbox)
3. [Ejemplos Prácticos](#ejemplos-prácticos)
4. [FAQs](#faqs)

---

## 🚪 LOGOUT CON CONFIRMACIÓN

### ¿Qué cambió?
Ahora cuando el usuario cierra sesión, aparece una **alerta de confirmación elegante** con SweetAlert2.

### 📸 Cómo se ve
```
┌─────────────────────────────────────┐
│  ⚠️  ¿Cerrar sesión?                 │
│                                     │
│  ¿Estás seguro de que deseas       │
│  salir de tu cuenta?                │
│                                     │
│  [Cancelar]    [Sí, cerrar sesión] │
└─────────────────────────────────────┘
```

### 🎯 Cómo funciona
1. El usuario hace clic en **"Cerrar Sesión"**
2. Se muestra una alerta de confirmación
3. Si confirma → Se cierra la sesión
4. Si cancela → Se queda en la página

### 🔧 Ubicaciones donde se implementó
- ✅ Navbar Desktop (menú usuario)
- ✅ Navbar Mobile (menú usuario)
- ✅ Perfil de usuario

---

## 🖼️ GALERÍA DE IMÁGENES - GLIGHTBOX

### ¿Qué es GLightbox?
Es una librería **ligera, moderna y sin dependencias** para crear galerías de imágenes interactivas.

### ✨ Características
- ✅ Zoom automático al hacer clic
- ✅ Navegación con flechas (anterior/siguiente)
- ✅ Soporte táctil (swipe en móvil)
- ✅ Animaciones suaves
- ✅ Responsive automático
- ✅ Muy ligera (solo 7KB)

### 📦 Instalación (ya hecha)
Se agregó automáticamente a:
```html
<!-- En resources/views/layouts/app.blade.php -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox@3.2.0/dist/css/glightbox.min.css">
<script src="https://cdn.jsdelivr.net/npm/glightbox@3.2.0/dist/js/glightbox.min.js"></script>
```

---

## 💡 EJEMPLOS PRÁCTICOS

### 1️⃣ Galería Básica Simple
```blade
<x-gallery 
    :images="[
        'images/photo1.jpg',
        'images/photo2.jpg',
        'images/photo3.jpg',
    ]"
/>
```

### 2️⃣ Galería con Títulos
```blade
<x-gallery 
    title="Mi Galería"
    subtitle="Fotos de nuestros productos"
    :images="[
        [
            'src' => 'images/photo1.jpg',
            'thumb' => 'images/photo1-thumb.jpg',
            'title' => 'Producto 1',
            'alt' => 'Foto producto 1'
        ],
        [
            'src' => 'images/photo2.jpg',
            'thumb' => 'images/photo2-thumb.jpg',
            'title' => 'Producto 2',
            'alt' => 'Foto producto 2'
        ],
    ]"
/>
```

### 3️⃣ Galería con Descripciones
```blade
@php
    $galeryImages = [
        [
            'full' => 'images/large1.jpg',
            'thumb' => 'images/thumb1.jpg',
            'title' => 'Librería RISITAS',
            'description' => 'Ubicada en Catac, Recuay',
            'alt' => 'Tienda exterior'
        ],
        [
            'full' => 'images/large2.jpg',
            'thumb' => 'images/thumb2.jpg',
            'title' => 'Sección de Libros',
            'description' => 'Gran variedad de títulos',
            'alt' => 'Estantes de libros'
        ],
    ];
@endphp

<x-gallery 
    title="Galería RISITAS"
    :images="$galeryImages"
    columns="grid-cols-1 md:grid-cols-2 lg:grid-cols-3"
/>
```

### 4️⃣ Galería en la Página de Productos
```blade
<!-- resources/views/pages/productos.blade.php -->
<div class="container mx-auto py-12">
    <x-gallery 
        title="Nuestros Productos"
        subtitle="Explora nuestra amplia colección"
        :images="$products->map(fn($p) => [
            'full' => asset($p->image),
            'thumb' => asset($p->image),
            'title' => $p->title,
            'alt' => $p->title
        ])->toArray()"
    />
</div>
```

### 5️⃣ Galería HTML Directo (sin componente)
```html
<!-- Necesita la clase 'glightbox' -->
<a href="imagen-grande.jpg" class="glightbox" data-title="Mi Foto">
    <img src="imagen-pequena.jpg" alt="Mi Foto">
</a>

<!-- Con descripción -->
<a href="imagen.jpg" class="glightbox" 
   data-title="Título" 
   data-description="Descripción de la imagen">
    <img src="preview.jpg" alt="Foto">
</a>

<!-- Galería agrupada (navegación entre fotos) -->
<a href="foto1.jpg" class="glightbox" data-gallery="mygallery">
    <img src="foto1.jpg" alt="Foto 1">
</a>
<a href="foto2.jpg" class="glightbox" data-gallery="mygallery">
    <img src="foto2.jpg" alt="Foto 2">
</a>
<a href="foto3.jpg" class="glightbox" data-gallery="mygallery">
    <img src="foto3.jpg" alt="Foto 3">
</a>
```

---

## 🎨 PROPIEDADES DEL COMPONENTE `<x-gallery>`

```blade
<x-gallery 
    title="Opcional: Título de la galería"
    subtitle="Opcional: Subtítulo"
    :images="array"  <!-- Requerido -->
    columns="grid-cols-1 sm:grid-cols-2 lg:grid-cols-3"  <!-- Opcional -->
    gap="gap-4"      <!-- Opcional -->
/>
```

### Formatos de `images`:

**Opción 1 - Simple (Solo URLs)**
```php
['image1.jpg', 'image2.jpg', 'image3.jpg']
```

**Opción 2 - Con thumbnails**
```php
[
    ['src' => 'image1.jpg', 'thumb' => 'thumb1.jpg'],
    ['src' => 'image2.jpg', 'thumb' => 'thumb2.jpg'],
]
```

**Opción 3 - Completo**
```php
[
    [
        'full' => 'image-full.jpg',      // Imagen completa (clic)
        'thumb' => 'image-thumb.jpg',     // Miniatura (preview)
        'src' => 'image-thumb.jpg',       // Alternativa a thumb
        'title' => 'Título',              // Título en GLightbox
        'description' => 'Descripción',   // Descrición en GLightbox
        'alt' => 'Texto alternativo'      // Alt para SEO
    ]
]
```

---

## 🚀 CASOS DE USO

### 📚 Galería de Libros
```blade
<x-gallery 
    title="Catálogo de Libros"
    subtitle="Descubre nuestros últimos títulos"
    :images="$books->map(fn($b) => [
        'full' => asset($b->cover_image),
        'thumb' => asset($b->cover_image),
        'title' => $b->title,
        'description' => $b->author,
        'alt' => $b->title
    ])->toArray()"
    columns="grid-cols-2 md:grid-cols-3 lg:grid-cols-5"
/>
```

### 📸 Fotos de la Tienda
```blade
<x-gallery 
    title="Galería RISITAS"
    subtitle="Visita nuestras instalaciones"
    :images="[
        ['src' => 'images/store-exterior.jpg', 'title' => 'Exterior'],
        ['src' => 'images/store-interior1.jpg', 'title' => 'Libros'],
        ['src' => 'images/store-interior2.jpg', 'title' => 'Papelería'],
    ]"
/>
```

### 🎓 Blog con Imágenes
```blade
<!-- En posts -->
<a href="{{ asset($post->featured_image) }}" class="glightbox">
    <img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" class="rounded-lg">
</a>
```

---

## ⌨️ CÓDIGO JAVASCRIPT (Si necesitas acceso programático)

```javascript
// Inicializar GLightbox con opciones personalizadas
if (typeof GLightbox !== 'undefined') {
    const lightbox = GLightbox({
        selector: '.glightbox',           // Selector de enlaces
        openEffect: 'zoom',                // Efecto: zoom, fade, none
        closeEffect: 'zoom',               // Efecto al cerrar
        touchNavigation: true,             // Navegación táctil
        loop: true,                        // Repetir galería
        autoplayVideos: true,              // Reproducir videos automáticamente
        descPosition: 'bottom',            // Posición descripción: top, bottom, bottom-inside
        preloadVideos: true,               // Precargar videos
    });
}

// Abrir galería programáticamente
// lightbox.open();

// Cerrar
// lightbox.close();

// Ir a la siguiente imagen
// lightbox.nextSlide();

// Ir a la anterior
// lightbox.prevSlide();
```

---

## 🎯 FUNCIÓN LOGOUT PERSONALIZADA

### Ubicación: `public/js/app.js`

```javascript
function confirmLogout() {
    if (typeof Swal === 'undefined') {
        // Fallback si SweetAlert2 no está disponible
        if (confirm('¿Estás seguro de que deseas cerrar sesión?')) {
            document.getElementById('logout-form')?.submit();
        }
        return;
    }

    Swal.fire({
        title: '¿Cerrar sesión?',
        text: '¿Estás seguro de que deseas salir de tu cuenta?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#F97316',      // Naranja RISITAS
        cancelButtonColor: '#6B7280',       // Gris
        confirmButtonText: 'Sí, cerrar sesión',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form')?.submit();
        }
    });
}

// Exportar globalmente
window.confirmLogout = confirmLogout;
```

### Cómo usarlo:
```html
<form method="POST" action="/logout" id="logout-form">
    @csrf
    <button type="button" onclick="confirmLogout()">
        Cerrar Sesión
    </button>
</form>
```

---

## 🐛 FAQs

### ¿Qué pasa si SweetAlert2 no carga?
**Respuesta:** El código tiene un fallback automático que usa `confirm()` del navegador.

### ¿Funciona en móviles?
**Respuesta:** Sí, completamente. GLightbox tiene soporte táctil completo con swipe.

### ¿Puedo personalizar los colores?
**Respuesta:** Sí, en el componente `<x-gallery>` o directamente en el CSS.

### ¿Soporta videos?
**Respuesta:** Sí, GLightbox soporta videos de YouTube, Vimeo, HTML5 videos, etc.
```html
<a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" class="glightbox">
    <img src="thumbnail.jpg" alt="Video">
</a>
```

### ¿Cómo optimizo imágenes?
**Recomendación:**
1. **Thumbnail:** 400x300px (10-30KB)
2. **Full:** 1200x900px (50-150KB)
3. Usar formatos modernos: WebP, AVIF
4. Implementar lazy loading

Ejemplo con optimización:
```php
[
    'full' => 'images/photo-full.webp',
    'thumb' => 'images/photo-thumb.jpg',
    'title' => 'Foto Optimizada',
    'alt' => 'Descripción'
]
```

### ¿Necesito hacer algo para que funcione?
**Respuesta:** No, todo está automatizado. Solo:
1. ✅ Usa `<x-gallery>` o la clase `glightbox`
2. ✅ Las imágenes se optimizarán solas con las animaciones

---

## 📞 SOPORTE TÉCNICO

Si tienes problemas:
1. Verifica que las imágenes existan en la ruta correcta
2. Comprueba la consola del navegador (F12 → Console)
3. Revisa que el asset() helper esté correctamente usado

---

**Desarrollado para RISITAS Librería** 📚✨
