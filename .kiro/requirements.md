# WingControl — Requerimientos Funcionales

## RF01. Registro de usuarios

**Descripción:** Módulo de autenticación con tres roles: Administrador, Mesero y Cocina.

**Criterios de aceptación:**
- Un usuario puede registrarse con nombre, correo y contraseña.
- El sistema cifra las contraseñas con bcrypt.
- Existen tres roles: `admin`, `mesero`, `cocina`.
- Un usuario no puede asignarse el rol `admin` por sí mismo al registrarse.
- El administrador puede crear y editar usuarios y asignar roles.
- El inicio de sesión funciona con correo y contraseña.
- El cierre de sesión invalida la sesión correctamente.
- Las rutas protegidas redirigen a login si el usuario no está autenticado.
- Cada rol solo puede acceder a las secciones autorizadas.
- El menú lateral muestra únicamente los módulos permitidos para el rol activo.

---

## RF02. Registro de productos

**Descripción:** CRUD completo de productos del restaurante.

**Criterios de aceptación:**
- Se pueden registrar productos con: nombre, descripción, categoría, precio y disponibilidad.
- La categoría se selecciona desde un `<select>` poblado con registros de la tabla `categorias`.
- El precio usa tipo `decimal(10,2)` y se muestra en pesos mexicanos (MXN).
- Se puede activar o desactivar la disponibilidad del producto.
- El listado incluye buscador por nombre/categoría y paginación de 10 registros.
- No es posible eliminar un producto que tenga pedidos o detalles relacionados.
- Las validaciones se muestran en español.

---

## RF03. Registro de categorías

**Descripción:** CRUD de categorías para clasificar los productos.

**Criterios de aceptación:**
- Se pueden registrar categorías con: nombre (único, máx. 100 car.), descripción y estado.
- El listado incluye buscador y paginación.
- No es posible eliminar una categoría que tenga productos relacionados.
- Las operaciones de crear, editar y eliminar muestran mensajes de confirmación o alertas.
- Las validaciones se muestran en español.

---

## RF04. Registro de salsas

**Descripción:** CRUD para administrar las salsas disponibles.

**Criterios de aceptación:**
- Campos: nombre, descripción, nivel de picante (entero 1–5).
- Se pueden relacionar salsas con productos mediante tabla pivote `producto_salsa`.
- Las salsas disponibles aparecen como opción al registrar pedidos de alitas/boneless.
- No se puede eliminar una salsa que esté referenciada en detalles de pedidos.

---

## RF05. Control de mesas

**Descripción:** CRUD para administrar las mesas del restaurante.

**Criterios de aceptación:**
- Campos: número de mesa (único), capacidad, estado (`disponible`, `ocupada`, `reservada`).
- El mesero puede ver el estado actual de todas las mesas.
- El estado cambia automáticamente a `ocupada` cuando se registra un pedido activo sobre la mesa.
- El estado regresa a `disponible` cuando el pedido asociado se cierra/paga.
- No se puede eliminar una mesa con pedidos activos.

---

## RF06. Registro de pedidos

**Descripción:** Módulo para que los meseros registren pedidos.

**Criterios de aceptación:**
- El mesero selecciona: mesa, productos, cantidades, salsas y observaciones.
- El sistema calcula subtotal y total en el backend (no solo en JS).
- El precio guardado en `detalle_pedidos.precio_unitario` corresponde al precio del producto al momento del pedido.
- Un pedido nuevo deja la mesa en estado `ocupada`.
- Se pueden agregar promociones vigentes al pedido.
- Las validaciones impiden cantidades ≤ 0 y precios negativos.

---

## RF07. Seguimiento de pedidos

**Descripción:** Panel para consultar y actualizar el estado de los pedidos.

**Criterios de aceptación:**
- Estados válidos: `pendiente`, `en_preparacion`, `listo`, `entregado`.
- El personal de cocina puede ver los pedidos pendientes y en preparación con sus detalles (productos, cantidades, salsas, observaciones).
- El mesero puede marcar un pedido como `entregado`.
- El administrador puede cambiar cualquier estado.
- Las transiciones de estado siguen el flujo lógico (no se puede pasar de `pendiente` a `entregado` directamente, excepto el administrador).
- El módulo de cocina solo muestra pedidos en estado `pendiente` y `en_preparacion`.

---

## RF08. Control de inventario

**Descripción:** Módulo para administrar ingredientes, recetas y movimientos de inventario.

**Criterios de aceptación:**
- Se pueden registrar entradas y salidas de ingredientes con motivo y fecha.
- Al confirmar un pedido, los ingredientes de cada producto se descuentan automáticamente según su receta.
- No se permiten existencias negativas; el sistema alerta si no hay suficiente ingrediente.
- El descuento de ingredientes ocurre una sola vez por pedido (no duplicado).
- Se usan transacciones de base de datos en operaciones de descuento.
- Se identifican los ingredientes con existencia por debajo del mínimo configurado.

---

## RF09. Registro de ventas

**Descripción:** Módulo para registrar el cobro de un pedido.

**Criterios de aceptación:**
- Se genera una venta a partir de un pedido en estado `entregado`.
- Campos de venta: fecha, total, método de pago, pedido relacionado, mesero responsable.
- Un pedido no puede generar más de una venta (restricción única en BD).
- Al registrar la venta, la mesa queda en estado `disponible`.
- El método de pago se selecciona desde la tabla `metodos_pago`.

---

## RF10. Panel de resumen (Dashboard)

**Descripción:** Dashboard administrativo con estadísticas reales.

**Criterios de aceptación:**
- Muestra: ventas del día, pedidos del día, mesas ocupadas, mesas disponibles, productos más vendidos e ingresos del día.
- Todos los datos provienen de consultas reales a PostgreSQL.
- Incluye al menos una gráfica con Chart.js (ej. productos más vendidos).
- No se muestran valores estáticos como si fueran datos reales.

---

## RF11. Historial y seguimiento

**Descripción:** Historial paginado de pedidos y ventas.

**Criterios de aceptación:**
- Filtros: fecha (desde/hasta), mesa, mesero, producto.
- Paginación de 10 registros por página.
- Cada registro tiene enlace a su detalle completo.
- El historial de pedidos incluye todos los estados (incluyendo cancelados si aplica).

---

## RF12. Reporte de ventas diarias

**Descripción:** Reporte filtrable por fecha con resumen de ventas.

**Criterios de aceptación:**
- Muestra: cantidad de pedidos, productos vendidos con cantidades, ingresos totales y métodos de pago.
- Permite seleccionar la fecha del reporte.
- Los datos coinciden con los registros de la tabla `ventas` y `detalle_pedidos`.

---

## RF13. Reporte de productos más vendidos

**Descripción:** Ranking de productos por demanda.

**Criterios de aceptación:**
- Muestra: nombre del producto, categoría, cantidad vendida e ingresos generados.
- Ordenado de mayor a menor cantidad vendida.
- Filtrable por periodo (fecha inicio y fecha fin).

---

## RF14. Reporte de inventario

**Descripción:** Estado actual del inventario de ingredientes.

**Criterios de aceptación:**
- Muestra: nombre del ingrediente, unidad de medida, existencia actual, existencia mínima, total de entradas, total de salidas.
- Resalta en rojo/naranja los ingredientes con existencia menor al mínimo.

---

## RF15. Reporte de ventas por mesero

**Descripción:** Reporte del desempeño de ventas por mesero.

**Criterios de aceptación:**
- Muestra: nombre del mesero, cantidad de pedidos atendidos, total vendido.
- Filtrable por rango de fechas.

---

## RF16. Reporte de cierre de caja

**Descripción:** Resumen de ingresos de una jornada por método de pago.

**Criterios de aceptación:**
- Muestra el total recaudado clasificado por: efectivo, tarjeta, transferencia y otros métodos registrados.
- Muestra el total general del corte.
- Filtrable por fecha/jornada.
- Se puede registrar un corte de caja (`cortes_caja`) para cerrar la jornada.

---

## RF17. Generación de PDF

**Descripción:** Descarga en PDF de los cinco reportes administrativos.

**Criterios de aceptación:**
- Se puede descargar en PDF: ventas diarias, productos más vendidos, inventario, ventas por mesero y cierre de caja.
- Cada PDF incluye: logotipo/nombre WingControl, título del reporte, fecha de generación y los datos correspondientes.
- Se usa DomPDF (`barryvdh/laravel-dompdf`) o biblioteca compatible con Laravel 13.
- El PDF se genera en el servidor, no en el navegador.

---

## RF18. Métodos de pago

**Descripción:** CRUD de métodos de pago.

**Criterios de aceptación:**
- Se pueden registrar métodos con nombre y estado.
- Registros iniciales: Efectivo, Tarjeta, Transferencia.
- No se puede eliminar un método de pago que esté usado en ventas existentes; solo se puede desactivar.
- El CRUD está disponible solo para el Administrador.

---

## RF19. Registro de ingredientes

**Descripción:** CRUD de ingredientes del inventario.

**Criterios de aceptación:**
- Campos: nombre, unidad de medida, cantidad disponible, existencia mínima.
- Unidades válidas: kilogramos, gramos, litros, mililitros, piezas (pueden ampliarse).
- Las unidades son consistentes entre las recetas y el inventario.
- Se puede registrar la cantidad disponible inicial al crear el ingrediente.

---

## RF20. Promociones y combos

**Descripción:** CRUD de promociones especiales.

**Criterios de aceptación:**
- Campos: nombre, descripción, productos incluidos (con cantidades), precio especial o porcentaje de descuento, fecha de inicio, fecha de fin, estado.
- Una promoción es vigente si: estado = activa AND fecha_inicio ≤ hoy ≤ fecha_fin.
- Al registrar un pedido, se muestran las promociones vigentes y se puede aplicar una.
- El cálculo del total con promoción se verifica en el backend.
- No se puede eliminar una promoción que haya sido aplicada en pedidos.
