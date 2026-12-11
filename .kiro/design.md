# WingControl — Diseño del Sistema

## Arquitectura general

- **Framework:** Laravel 13 (MVC)
- **ORM:** Eloquent
- **Base de datos:** PostgreSQL (`wing_control`)
- **Frontend:** Blade + Bootstrap 5 + Bootstrap Icons + Chart.js (CDN)
- **Generación de PDF:** `barryvdh/laravel-dompdf`
- **Autenticación:** Laravel Breeze (modo Blade) o implementación manual con `Auth`
- **Autorización:** Middleware personalizado por rol + Gates cuando corresponda

---

## Estructura de la base de datos

### users
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| name | varchar(100) | |
| email | varchar(255) UNIQUE | |
| email_verified_at | timestamp nullable | |
| password | varchar(255) | bcrypt |
| rol | enum('admin','mesero','cocina') | default: mesero |
| activo | boolean | default: true |
| remember_token | varchar(100) nullable | |
| created_at / updated_at | timestamp | |

> Nota: La tabla `users` ya existe (migración base). Se agregará el campo `rol` y `activo` mediante nueva migración.

---

### categorias ✅ (ya existe)
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| nombre | varchar(100) UNIQUE | |
| descripcion | text nullable | |
| estado | boolean | default: true |
| created_at / updated_at | timestamp | |

---

### productos
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| categoria_id | bigint FK → categorias | |
| nombre | varchar(150) | |
| descripcion | text nullable | |
| precio | decimal(10,2) | |
| disponible | boolean | default: true |
| created_at / updated_at | timestamp | |

---

### salsas
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| nombre | varchar(100) UNIQUE | |
| descripcion | text nullable | |
| nivel_picante | smallint | 1–5 |
| activa | boolean | default: true |
| created_at / updated_at | timestamp | |

---

### producto_salsa (pivote)
| Columna | Tipo | Notas |
|---|---|---|
| producto_id | bigint FK → productos | |
| salsa_id | bigint FK → salsas | |
| PK compuesta (producto_id, salsa_id) | | |

---

### mesas
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| numero | smallint UNIQUE | |
| capacidad | smallint | |
| estado | enum('disponible','ocupada','reservada') | default: disponible |
| created_at / updated_at | timestamp | |

---

### pedidos
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| mesa_id | bigint FK → mesas | |
| user_id | bigint FK → users | (mesero) |
| estado | enum('pendiente','en_preparacion','listo','entregado') | default: pendiente |
| observaciones | text nullable | |
| subtotal | decimal(10,2) | calculado en backend |
| total | decimal(10,2) | calculado en backend |
| created_at / updated_at | timestamp | |

---

### detalle_pedidos
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| pedido_id | bigint FK → pedidos | |
| producto_id | bigint FK → productos | |
| cantidad | smallint | |
| precio_unitario | decimal(10,2) | precio al momento del pedido |
| subtotal | decimal(10,2) | cantidad × precio_unitario |
| observaciones | text nullable | |
| created_at / updated_at | timestamp | |

---

### detalle_pedido_salsa (pivote)
| Columna | Tipo | Notas |
|---|---|---|
| detalle_pedido_id | bigint FK → detalle_pedidos | |
| salsa_id | bigint FK → salsas | |
| PK compuesta | | |

---

### ingredientes
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| nombre | varchar(150) UNIQUE | |
| unidad_medida | varchar(50) | kg, g, L, mL, piezas |
| cantidad_disponible | decimal(10,3) | |
| existencia_minima | decimal(10,3) | |
| created_at / updated_at | timestamp | |

---

### recetas (producto → ingredientes)
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| producto_id | bigint FK → productos | |
| ingrediente_id | bigint FK → ingredientes | |
| cantidad | decimal(10,3) | cantidad necesaria por unidad de producto |
| created_at / updated_at | timestamp | |
| UNIQUE(producto_id, ingrediente_id) | | |

---

### movimientos_inventario
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| ingrediente_id | bigint FK → ingredientes | |
| tipo | enum('entrada','salida') | |
| cantidad | decimal(10,3) | |
| motivo | varchar(255) nullable | |
| pedido_id | bigint FK → pedidos nullable | (para salidas automáticas) |
| user_id | bigint FK → users | quien registró |
| created_at / updated_at | timestamp | |

---

### metodos_pago
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| nombre | varchar(100) UNIQUE | |
| activo | boolean | default: true |
| created_at / updated_at | timestamp | |

---

### ventas
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| pedido_id | bigint FK → pedidos UNIQUE | (una venta por pedido) |
| user_id | bigint FK → users | mesero responsable |
| metodo_pago_id | bigint FK → metodos_pago | |
| total | decimal(10,2) | |
| fecha_venta | date | |
| created_at / updated_at | timestamp | |

---

### promociones
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| nombre | varchar(150) | |
| descripcion | text nullable | |
| tipo_descuento | enum('precio_fijo','porcentaje') | |
| valor_descuento | decimal(10,2) | precio especial o % |
| fecha_inicio | date | |
| fecha_fin | date | |
| activa | boolean | default: true |
| created_at / updated_at | timestamp | |

---

### producto_promocion (pivote)
| Columna | Tipo | Notas |
|---|---|---|
| promocion_id | bigint FK → promociones | |
| producto_id | bigint FK → productos | |
| cantidad | smallint | cantidad incluida en la promo |
| PK compuesta | | |

---

### detalle_pedido_promocion
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| pedido_id | bigint FK → pedidos | |
| promocion_id | bigint FK → promociones | |
| precio_aplicado | decimal(10,2) | precio al momento de aplicar |
| created_at / updated_at | timestamp | |

---

### cortes_caja
| Columna | Tipo | Notas |
|---|---|---|
| id | bigserial PK | |
| user_id | bigint FK → users | admin que realiza el corte |
| fecha_corte | date | |
| total_efectivo | decimal(10,2) | |
| total_tarjeta | decimal(10,2) | |
| total_transferencia | decimal(10,2) | |
| total_otros | decimal(10,2) | |
| total_general | decimal(10,2) | |
| observaciones | text nullable | |
| created_at / updated_at | timestamp | |

---

## Relaciones Eloquent

### Categoria
```php
hasMany(Producto::class)
```

### Producto
```php
belongsTo(Categoria::class)
belongsToMany(Salsa::class, 'producto_salsa')
hasMany(Receta::class)
belongsToMany(Promocion::class, 'producto_promocion')->withPivot('cantidad')
```

### Salsa
```php
belongsToMany(Producto::class, 'producto_salsa')
```

### Mesa
```php
hasMany(Pedido::class)
```

### Pedido
```php
belongsTo(Mesa::class)
belongsTo(User::class)
hasMany(DetallePedido::class)
hasOne(Venta::class)
hasMany(MovimientoInventario::class)
hasMany(DetallePedidoPromocion::class)
```

### DetallePedido
```php
belongsTo(Pedido::class)
belongsTo(Producto::class)
belongsToMany(Salsa::class, 'detalle_pedido_salsa')
```

### Ingrediente
```php
hasMany(Receta::class)
hasMany(MovimientoInventario::class)
```

### Receta
```php
belongsTo(Producto::class)
belongsTo(Ingrediente::class)
```

### Venta
```php
belongsTo(Pedido::class)
belongsTo(User::class)
belongsTo(MetodoPago::class)
```

### Promocion
```php
belongsToMany(Producto::class, 'producto_promocion')->withPivot('cantidad')
hasMany(DetallePedidoPromocion::class)
```

### User
```php
hasMany(Pedido::class)
hasMany(Venta::class)
hasMany(MovimientoInventario::class)
hasMany(CorteCaja::class)
```

---

## Middleware de roles

Se implementará un middleware `RolMiddleware` que verifica el campo `rol` del usuario autenticado:

```php
// Rutas de administrador
Route::middleware(['auth', 'rol:admin'])->group(function () { ... });

// Rutas de mesero y administrador
Route::middleware(['auth', 'rol:admin,mesero'])->group(function () { ... });

// Rutas de cocina y administrador
Route::middleware(['auth', 'rol:admin,cocina'])->group(function () { ... });
```

---

## Diseño de interfaz

- Sidebar fijo de 250px, fondo `#181818`
- Color de acento: `#FF781F` (naranja)
- Fondo principal: `#F4F5F7`
- Encabezados de tabla: `#181818` / texto blanco
- Botón principal: `.btn-wing` (naranja)
- Tarjetas con `border-radius: 12px` y sombra suave
- Alertas de éxito (verde) y error (rojo) con `alert-dismissible`
- Confirmación de eliminación con `confirm()` nativo o modal Bootstrap
- Paginación Bootstrap 5 (ya configurada en `AppServiceProvider`)
- Chart.js para gráficas del Dashboard (CDN)
- Toda la interfaz en español

---

## Notas de implementación

1. Los nombres de tablas en español con `protected $table` explícito en cada modelo para evitar problemas con la pluralización automática de Laravel.
2. `decimal(10,2)` para precios; `decimal(10,3)` para cantidades de ingredientes.
3. Las migraciones ya ejecutadas nunca se modifican; cualquier cambio va en una nueva migración `alter_table_*`.
4. El campo `rol` en `users` se agrega con una nueva migración.
5. DomPDF se instala con `composer require barryvdh/laravel-dompdf` antes de implementar RF17.
6. Los seeders usan `firstOrCreate` para ser idempotentes.
7. Las operaciones de inventario usan `DB::transaction()`.
