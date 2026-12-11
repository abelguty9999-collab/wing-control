# WingControl — Tareas de implementación

## FASE 1 — Verificación del proyecto existente

- [x] 1.1 Analizar estructura de archivos del proyecto
- [x] 1.2 Revisar migraciones existentes (users, cache, jobs, categorias — todas ejecutadas)
- [x] 1.3 Revisar CategoriaController, modelo, factory, seeder y vistas
- [x] 1.4 Revisar DashboardController y vista dashboard
- [x] 1.5 Revisar layout principal (layouts/app.blade.php)
- [x] 1.6 Revisar rutas (web.php)
- [x] 1.7 Verificar AppServiceProvider (paginación Bootstrap 5 ya configurada)
- [x] 1.8 Verificar conexión con PostgreSQL (migraciones ejecutadas correctamente)
- [x] 1.9 Revisar dependencias (composer.json)
- [ ] 1.10 Corregir mensajes de validación en español en CategoriaController (mensajesValidacion() existe pero no se usa)
- [ ] 1.11 Agregar alerta de errores al layout para mostrar errores de validación
- [ ] 1.12 Proteger la ruta destroy de categorías para verificar productos relacionados
- [ ] 1.13 Ejecutar CategoriaSeeder para tener datos de prueba
- [ ] 1.14 Generar requirements.md, design.md y tasks.md ✅

---

## FASE 2 — Catálogos

### 2A. Correcciones a categorías (RF03)
- [ ] 2A.1 Usar mensajes de validación en español en store() y update()
- [ ] 2A.2 Agregar restricción de eliminación si hay productos relacionados
- [ ] 2A.3 Agregar alerta de errores generales al layout

### 2B. Productos (RF02)
- [ ] 2B.1 Crear migración `create_productos_table`
- [ ] 2B.2 Crear modelo `Producto` con relaciones
- [ ] 2B.3 Crear `ProductoFactory`
- [ ] 2B.4 Crear `ProductoSeeder` con datos coherentes
- [ ] 2B.5 Crear `ProductoController` (resource completo)
- [ ] 2B.6 Registrar ruta resource en web.php
- [ ] 2B.7 Crear vistas: index, create, edit, show, form (parcial)
- [ ] 2B.8 Habilitar enlace de Productos en el sidebar
- [ ] 2B.9 Agregar contador de productos al Dashboard
- [ ] 2B.10 Ejecutar migración y seeder
- [ ] 2B.11 Prueba funcional del CRUD de productos

### 2C. Salsas (RF04)
- [ ] 2C.1 Crear migración `create_salsas_table`
- [ ] 2C.2 Crear migración `create_producto_salsa_table` (pivote)
- [ ] 2C.3 Crear modelo `Salsa` con relaciones
- [ ] 2C.4 Crear `SalsaSeeder`
- [ ] 2C.5 Crear `SalsaController` (resource)
- [ ] 2C.6 Registrar ruta resource
- [ ] 2C.7 Crear vistas Blade del CRUD
- [ ] 2C.8 Habilitar enlace en sidebar
- [ ] 2C.9 Ejecutar migraciones y seeder
- [ ] 2C.10 Prueba funcional

### 2D. Ingredientes (RF19)
- [ ] 2D.1 Crear migración `create_ingredientes_table`
- [ ] 2D.2 Crear modelo `Ingrediente`
- [ ] 2D.3 Crear `IngredienteSeeder`
- [ ] 2D.4 Crear `IngredienteController` (resource)
- [ ] 2D.5 Crear vistas Blade del CRUD
- [ ] 2D.6 Habilitar enlace en sidebar
- [ ] 2D.7 Ejecutar migración y seeder
- [ ] 2D.8 Prueba funcional

### 2E. Métodos de pago (RF18)
- [ ] 2E.1 Crear migración `create_metodos_pago_table`
- [ ] 2E.2 Crear modelo `MetodoPago`
- [ ] 2E.3 Crear `MetodoPagoSeeder` (Efectivo, Tarjeta, Transferencia)
- [ ] 2E.4 Crear `MetodoPagoController` (resource)
- [ ] 2E.5 Crear vistas Blade del CRUD
- [ ] 2E.6 Habilitar enlace en sidebar
- [ ] 2E.7 Ejecutar migración y seeder
- [ ] 2E.8 Prueba funcional

### 2F. Mesas (RF05)
- [ ] 2F.1 Crear migración `create_mesas_table`
- [ ] 2F.2 Crear modelo `Mesa`
- [ ] 2F.3 Crear `MesaSeeder` (10 mesas de prueba)
- [ ] 2F.4 Crear `MesaController` (resource)
- [ ] 2F.5 Crear vistas Blade del CRUD con visualización de estado
- [ ] 2F.6 Habilitar enlace en sidebar
- [ ] 2F.7 Ejecutar migración y seeder
- [ ] 2F.8 Prueba funcional

---

## FASE 3 — Autenticación y autorización (RF01)

- [ ] 3.1 Crear migración `add_rol_activo_to_users_table`
- [ ] 3.2 Actualizar modelo `User` (campo rol, cast, relaciones)
- [ ] 3.3 Crear `UserSeeder` (un admin, un mesero, un cocinero)
- [ ] 3.4 Crear controlador `AuthController` (login, logout, registro)
- [ ] 3.5 Crear vistas: login.blade.php, registro.blade.php
- [ ] 3.6 Crear `RolMiddleware` y registrarlo en `bootstrap/app.php`
- [ ] 3.7 Proteger todas las rutas existentes con middleware `auth`
- [ ] 3.8 Aplicar middleware de rol a rutas administrativas
- [ ] 3.9 Crear `UserController` para administración de usuarios (solo admin)
- [ ] 3.10 Crear vistas del CRUD de usuarios
- [ ] 3.11 Actualizar el sidebar para mostrar módulos según rol
- [ ] 3.12 Actualizar barra superior con nombre y rol del usuario autenticado
- [ ] 3.13 Agregar botón de cerrar sesión en la barra superior
- [ ] 3.14 Prueba funcional: login, logout, restricción por roles

---

## FASE 4 — Operaciones del restaurante

### 4A. Recetas (RF08 parcial)
- [ ] 4A.1 Crear migración `create_recetas_table`
- [ ] 4A.2 Crear modelo `Receta` con relaciones
- [ ] 4A.3 Crear `RecetaController` (gestión desde el detalle del producto)
- [ ] 4A.4 Crear vistas para agregar/editar/eliminar ingredientes de una receta
- [ ] 4A.5 Prueba funcional

### 4B. Promociones y combos (RF20)
- [ ] 4B.1 Crear migración `create_promociones_table`
- [ ] 4B.2 Crear migración `create_producto_promocion_table`
- [ ] 4B.3 Crear migración `create_detalle_pedido_promocion_table`
- [ ] 4B.4 Crear modelo `Promocion` con relaciones
- [ ] 4B.5 Crear `PromocionSeeder`
- [ ] 4B.6 Crear `PromocionController` (resource)
- [ ] 4B.7 Crear vistas Blade del CRUD
- [ ] 4B.8 Lógica de vigencia automática
- [ ] 4B.9 Prueba funcional

### 4C. Pedidos (RF06)
- [ ] 4C.1 Crear migración `create_pedidos_table`
- [ ] 4C.2 Crear migración `create_detalle_pedidos_table`
- [ ] 4C.3 Crear migración `create_detalle_pedido_salsa_table`
- [ ] 4C.4 Crear modelos `Pedido` y `DetallePedido` con relaciones
- [ ] 4C.5 Crear `PedidoController` con lógica de cálculo backend
- [ ] 4C.6 Crear vistas: index, create (con selección de productos/salsas), show
- [ ] 4C.7 Lógica para cambiar estado de mesa al crear pedido
- [ ] 4C.8 Integración de promociones vigentes en el formulario de pedido
- [ ] 4C.9 Prueba funcional del flujo completo de pedido

### 4D. Panel de cocina y seguimiento (RF07)
- [ ] 4D.1 Crear `CocinaController` para el panel de cocina
- [ ] 4D.2 Crear vista del panel de cocina (pedidos pendientes/en preparación)
- [ ] 4D.3 Implementar cambios de estado con validación de transiciones
- [ ] 4D.4 Proteger rutas de cocina con middleware `rol:admin,cocina`
- [ ] 4D.5 Prueba funcional del flujo de estados

### 4E. Inventario (RF08)
- [ ] 4E.1 Crear migración `create_movimientos_inventario_table`
- [ ] 4E.2 Crear modelo `MovimientoInventario`
- [ ] 4E.3 Crear `InventarioController` (entradas, salidas, consulta)
- [ ] 4E.4 Implementar descuento automático al confirmar pedido (con transacción)
- [ ] 4E.5 Alerta de ingredientes bajo mínimo
- [ ] 4E.6 Prueba funcional con verificación de no-negativos y no-duplicados

### 4F. Ventas y pagos (RF09)
- [ ] 4F.1 Crear migración `create_ventas_table`
- [ ] 4F.2 Crear modelo `Venta`
- [ ] 4F.3 Crear `VentaController` (registro de cobro de pedido)
- [ ] 4F.4 Lógica para liberar mesa al registrar venta
- [ ] 4F.5 Restricción de venta única por pedido
- [ ] 4F.6 Prueba funcional del flujo pedido → venta

---

## FASE 5 — Administración y reportes

### 5A. Dashboard con datos reales (RF10)
- [ ] 5A.1 Actualizar `DashboardController` con consultas reales
- [ ] 5A.2 Agregar tarjetas: pedidos del día, mesas, ingresos del día
- [ ] 5A.3 Integrar Chart.js con datos de productos más vendidos
- [ ] 5A.4 Prueba: verificar que los datos coincidan con la BD

### 5B. Historial (RF11)
- [ ] 5B.1 Crear `HistorialController` (pedidos y ventas)
- [ ] 5B.2 Crear vistas con filtros y paginación
- [ ] 5B.3 Vista de detalle individual

### 5C. Reportes (RF12–RF16)
- [ ] 5C.1 Crear `ReporteController`
- [ ] 5C.2 Reporte ventas diarias (RF12)
- [ ] 5C.3 Reporte productos más vendidos (RF13)
- [ ] 5C.4 Reporte inventario (RF14)
- [ ] 5C.5 Reporte ventas por mesero (RF15)
- [ ] 5C.6 Reporte cierre de caja (RF16) + migración `create_cortes_caja_table`
- [ ] 5C.7 Vistas Blade para cada reporte

### 5D. Generación de PDF (RF17)
- [ ] 5D.1 Instalar `barryvdh/laravel-dompdf` (`composer require`)
- [ ] 5D.2 Crear vistas Blade para PDF de cada reporte
- [ ] 5D.3 Agregar botón "Descargar PDF" en cada reporte
- [ ] 5D.4 Prueba de generación de los 5 PDFs

---

## FASE 6 — Finalización

- [ ] 6.1 Pruebas funcionales de todos los CRUD
- [ ] 6.2 Verificar los 20 requerimientos funcionales
- [ ] 6.3 Ejecutar `composer audit` y resolver vulnerabilidades
- [ ] 6.4 Preparar `.gitignore` para excluir `.env`, `vendor/`, `node_modules/`
- [ ] 6.5 Crear `.env.example` actualizado (sin contraseñas reales)
- [ ] 6.6 Documentar instrucciones de instalación en `README.md`
- [ ] 6.7 Preparar variables de entorno para Railway
- [ ] 6.8 Revisión final de seguridad (CSRF, fillable, middleware)

---

## Orden de ejecución recomendado

1. Fase 1 (completar correcciones pendientes) → ya en progreso
2. Fase 2A (correcciones categorías) → esta sesión
3. Fase 2B (productos) → esta sesión
4. Fase 2C–2F (salsas, ingredientes, métodos pago, mesas) → siguiente sesión
5. Fase 3 (autenticación) → antes de operaciones
6. Fase 4 (operaciones) → núcleo del sistema
7. Fase 5 (reportes) → después de tener datos reales
8. Fase 6 (finalización)
