# Guía Rápida de Prueba - Módulo de Productos

## Requisitos Previos

1. **Migrations Ejecutadas**
   ```bash
   cd c:/xampp/htdocs/RISITAS
   php artisan migrate
   ```

2. **Storage Link Creado**
   ```bash
   php artisan storage:link
   ```

3. **Usuario Admin Creado**
   ```bash
   # Opción 1: Crear manualmente en BD
   INSERT INTO users (name, email, password, is_admin, created_at, updated_at) 
   VALUES ('Admin', 'admin@risitas.com', BCRYPT('password'), 1, NOW(), NOW());

   # Opción 2: Usar Tinker
   php artisan tinker
   >>> User::create(['name' => 'Admin', 'email' => 'admin@risitas.com', 'password' => bcrypt('password'), 'is_admin' => true])
   ```

4. **Categorías Existentes**
   - El sistema requiere que haya al menos una categoría activa
   - Crea una si no existe:
   ```bash
   php artisan tinker
   >>> Category::create(['name' => 'Ficción', 'slug' => 'ficcion', 'active' => true])
   ```

## Pasos de Prueba

### 1. Verificar Rutas
```bash
php artisan route:list | grep productos
```
Debe mostrar 7 rutas (index, create, store, show, edit, update, destroy)

### 2. Acceder al Panel
1. Ir a: `http://localhost:8000/login`
2. Iniciar sesión con las credenciales del admin
3. Navegar a: `http://localhost:8000/admin/productos`

### 3. Crear Producto de Prueba
1. Click en "+ Nuevo Producto"
2. Completar con:
   - **Título:** "Don Quixote"
   - **Descripción:** "Classic novel by Miguel de Cervantes"
   - **Precio:** 29.99
   - **Stock:** 50
   - **Categoría:** (seleccionar la existente)
   - **Autor:** "Miguel de Cervantes"
   - **ISBN:** "978-0-14-028329-5"
   - **Editorial:** "Penguin Classics"
   - **Año:** 2003
   - **Páginas:** 720
   - **Imagen:** (subir una imagen JPG/PNG)
3. Click en "Crear Producto"
4. Verificar que aparezca en el listado

### 4. Verificar Listado
- [ ] Producto aparece en la tabla
- [ ] Imagen se carga correctamente
- [ ] Stock muestra 50 (verde)
- [ ] Precio muestra $29.99
- [ ] Categoría es correcta

### 5. Probar Filtros
1. En el listado, usar búsqueda: "Don" → debe encontrar el producto
2. Filtrar por categoría → debe mostrar el producto
3. Ordenar por precio → debe funcionar
4. Limpiar filtros → debe resetear

### 6. Editar Producto
1. Click en ✏️ junto al producto
2. Cambiar precio a 24.99
3. Cambiar stock a 75
4. Click "Guardar Cambios"
5. Verificar que los cambios se hayan guardado

### 7. Ver Detalles
1. Click en 👁️ junto al producto
2. Verificar que se muestren todos los datos correctamente
3. Click en "Editar" → debe ir al formulario de edición

### 8. Probar Validaciones
1. Intentar crear producto sin título → debe mostrar error
2. Intentar crear sin precio → debe mostrar error
3. Intentar crear sin categoría → debe mostrar error
4. Intentar subir archivo > 2MB → debe rechazar
5. Intentar subir no-imagen → debe rechazar

### 9. Eliminar Producto
1. Click en 🗑️ junto al producto
2. Confirmar en el diálogo
3. Verificar que el producto desaparezca del listado (está en soft delete)

## Verificaciones en Base de Datos

```sql
-- Ver todos los productos
SELECT id, title, price, stock, category_id, active FROM products;

-- Ver productos eliminados (soft delete)
SELECT id, title, deleted_at FROM products WHERE deleted_at IS NOT NULL;

-- Ver estadísticas
SELECT COUNT(*) as total, SUM(stock) as stock_total, AVG(price) as precio_promedio FROM products WHERE deleted_at IS NULL;
```

## Pruebas de Seguridad

### 1. Sin Autenticación
- Intentar acceder a `/admin/productos` sin login
- Debe redirigir a `/login`

### 2. Usuario No Admin
- Crear usuario normal (sin `is_admin = true`)
- Intentar acceder a `/admin/productos`
- Debe redirigir a inicio

### 3. CSRF Protection
- Inspeccionar código fuente de formulario
- Debe tener un campo `_token` con valor

## Pruebas del Frontend (Tienda)

El módulo también actualiza el frontend:

```
GET /productos - Listar productos públicos
GET /productos/{id} - Ver detalles del producto
```

Verificar que:
- [ ] Los productos activos se muestren
- [ ] Los productos inactivos NO se muestren
- [ ] Los filtros funcionen correctamente
- [ ] Las imágenes se carguen

## Checklist Final

- [ ] Controlador CRUD funciona completamente
- [ ] Vistas Blade se renderizan correctamente
- [ ] Gestión de imágenes funciona (carga y eliminación)
- [ ] Validaciones funcionan (frontend y backend)
- [ ] Filtros y búsqueda funcionan
- [ ] Seguridad (middleware y CSRF) funciona
- [ ] BD se actualiza correctamente
- [ ] Soft deletes funciona
- [ ] Paginación funciona

## Errores Comunes y Soluciones

### Error: "Storage link not created"
```bash
php artisan storage:link
```

### Error: "No authorized"
Verificar que `is_admin = 1` en la tabla users

### Error: "Column not found"
Ejecutar migrations:
```bash
php artisan migrate:fresh
```

### Imágenes no se cargan
1. Verificar que `public/storage` sea un enlace simbólico
2. Verificar permisos: `chmod 755 storage/app/public`

### Formulario no envía
1. Verificar que `@csrf` esté en el formulario
2. Limpiar caché: `php artisan cache:clear`

---

**Última actualización:** 2026-06-30
