@php
    $lineasGuardadas = isset($pedido) ? $pedido->detalles->map(fn ($detalle) => [
        'producto_id' => $detalle->producto_id,
        'cantidad' => $detalle->cantidad,
        'observaciones' => $detalle->observaciones,
        'salsas' => $detalle->salsas->modelKeys(),
    ]) : [];
    $productosGuardados = isset($pedido) ? $pedido->detalles->mapWithKeys(fn ($detalle) => [
        $detalle->producto_id => ['nombre' => $detalle->producto->nombre, 'precio' => $detalle->producto->precio],
    ]) : [];
    $productosConRecetas = $productos->collapse()->keyBy('id');
    if (isset($pedido)) {
        $productosConRecetas = $productosConRecetas->union($pedido->detalles->pluck('producto')->keyBy('id'));
    }
    $inventario = [];
    $consumoRegistrado = $consumoRegistrado ?? [];
    $recetas = $productosConRecetas->map(function ($producto) use (&$inventario, $consumoRegistrado) {
        return $producto->recetas->mapWithKeys(function ($receta) use (&$inventario, $consumoRegistrado) {
            $ingrediente = $receta->ingrediente;
            $inventario[$ingrediente->id] = [
                'nombre' => $ingrediente->nombre,
                'cantidad' => $ingrediente->existenciaEnMilesimas() + ($consumoRegistrado[$ingrediente->id] ?? 0),
            ];

            return [$ingrediente->id => $receta->cantidadEnMilesimas()];
        });
    });
    $reglasPromocion = $promocionesVigentes->mapWithKeys(fn ($promo) => [
        $promo->id => [
            'nombre' => $promo->nombre,
            'tipo' => $promo->tipo_descuento,
            'valor' => $promo->valor_descuento,
            'productos' => $promo->productos->map(fn ($producto) => [
                'id' => $producto->id, 'nombre' => $producto->nombre, 'cantidad' => $producto->pivot->cantidad,
            ]),
        ],
    ]);
@endphp
<script>
(() => {
    const salsas = @js($salsas);
    const promociones = @js($reglasPromocion);
    const guardados = @js($productosGuardados);
    const recetas = @js($recetas);
    const inventario = @js($inventario);
    const lista = document.getElementById('items-lista');
    const selector = document.getElementById('promocion_id');
    const botonesPromocion = [...document.querySelectorAll('[data-promocion]')];
    const mensajeCombos = document.getElementById('mensaje-combos');
    const modal = document.getElementById('modal-salsas');
    const cantidadModal = document.getElementById('modal-cantidad');
    const observaciones = document.getElementById('modal-obs');
    const tarjetas = [...document.querySelectorAll('.producto-card')];
    const catalogo = new Map(tarjetas.map(({dataset}) => [dataset.id, dataset]));
    const lineas = new Map();
    let siguiente = 0;
    let productoActual;

    const centavos = precio => Math.round(Number(precio) * 100);
    const dinero = importe => '$' + (importe / 100).toFixed(2);

    function lineasDe(productoId) {
        return [...lineas.values()].filter(linea => linea.productoId === String(productoId));
    }

    function calcularConsumo(lineas, servidos = {}) {
        for (const {productoId, cantidad} of lineas) {
            for (const [ingrediente, cantidadPorPorcion] of Object.entries(recetas[productoId] ?? {})) {
                servidos[ingrediente] = (servidos[ingrediente] ?? 0) + cantidadPorPorcion * cantidad;
            }
        }

        return servidos;
    }

    function faltante(consumo) {
        return Object.keys(consumo).find(id => consumo[id] > inventario[id].cantidad);
    }

    function porcionesRestantes(productoId, consumo) {
        return Math.min(...Object.entries(recetas[productoId] ?? {}).map(([id, cantidad]) =>
            Math.max(0, Math.floor((inventario[id].cantidad - (consumo[id] ?? 0)) / cantidad))
        ));
    }

    function mostrarTotal() {
        const subtotal = [...lineas.values()].reduce((total, linea) => total + linea.precio * linea.cantidad, 0);
        let total = subtotal;
        let mensaje = '';
        let aplicable = true;
        const promo = selector?.value ? promociones[selector.value] : null;

        if (promo) {
            const esCombo = promo.tipo === 'precio_fijo';
            const valor = centavos(promo.valor);
            const requisitos = promo.productos.map(({nombre, cantidad}) => cantidad + ' × ' + nombre).join(', ');
            mensaje = requisitos || 'Descuento sobre el subtotal del pedido.';
            aplicable = esCombo ? promo.productos.length > 0 : valor > 0 && valor <= 10000;
            let base = promo.productos.length ? 0 : subtotal;

            for (const producto of promo.productos) {
                const candidatas = lineasDe(producto.id);
                let faltan = Number(producto.cantidad);
                if (candidatas.reduce((total, linea) => total + linea.cantidad, 0) < faltan) aplicable = false;

                for (const linea of candidatas) {
                    const unidades = esCombo ? Math.min(faltan, linea.cantidad) : linea.cantidad;
                    base += unidades * linea.precio;
                    faltan -= unidades;
                }
            }

            if (aplicable) {
                total += esCombo ? valor - base : -Math.round(base * valor / 10000);
            } else {
                mensaje = requisitos ? 'Faltan productos o cantidades. Requiere: ' + requisitos : 'Promoción sin configuración válida.';
            }
        }

        const ayuda = document.getElementById('requisitos-promocion');
        if (ayuda) {
            document.getElementById('promocion-seleccionada').hidden = !promo;
            document.getElementById('nombre-promocion').textContent = promo?.nombre ?? '';
            ayuda.textContent = mensaje;
        }

        for (const boton of botonesPromocion) {
            const seleccionada = boton.dataset.promocion === selector.value;
            boton.setAttribute('aria-pressed', String(seleccionada));
            boton.closest('[data-tarjeta-promocion]').classList.toggle('border-warning', seleccionada);
        }
        const consumo = calcularConsumo(lineas.values());
        const ingredienteFaltante = faltante(consumo);
        for (const tarjeta of tarjetas) {
            const porciones = porcionesRestantes(tarjeta.dataset.id, consumo);
            tarjeta.disabled = porciones === 0;
            tarjeta.querySelector('[data-porciones]').textContent = porciones === Infinity
                ? 'Sin receta de inventario'
                : (porciones === 0 ? 'Sin porciones disponibles' : porciones + ' porciones disponibles');
        }
        const aviso = document.getElementById('aviso-inventario');
        aviso.hidden = !ingredienteFaltante;
        aviso.textContent = ingredienteFaltante ? 'No alcanza el inventario de ' + inventario[ingredienteFaltante].nombre + '.' : '';
        document.getElementById('total-display').textContent = dinero(total);
        document.getElementById('msg-vacio').hidden = lineas.size > 0;
        document.getElementById('btn-confirmar').disabled = lineas.size === 0 || !aplicable || Boolean(ingredienteFaltante);
    }

    function agregar({producto_id, cantidad, observaciones, salsas}) {
        const productoId = String(producto_id);
        const producto = catalogo.get(productoId) ?? guardados[productoId];
        cantidad = Number(cantidad);
        if (!producto || !Number.isInteger(cantidad) || cantidad < 1 || cantidad > 50) return;

        const id = siguiente++;
        const precio = centavos(producto.precio);
        const fila = document.createElement('div');
        fila.className = 'd-flex justify-content-between align-items-start gap-2 mb-2 border-bottom pb-2';
        const resumen = document.createElement('div');
        resumen.className = 'small flex-grow-1';
        const nombre = document.createElement('div');
        nombre.className = 'fw-semibold';
        nombre.textContent = producto.nombre;
        const cantidadTexto = document.createElement('small');
        cantidadTexto.textContent = '×' + cantidad + (observaciones ? ' · ' + observaciones : '');
        resumen.append(nombre, cantidadTexto);
        const importe = document.createElement('span');
        importe.className = 'badge bg-dark';
        importe.textContent = dinero(precio * cantidad);
        const quitar = document.createElement('button');
        quitar.type = 'button';
        quitar.className = 'btn btn-outline-secondary btn-sm';
        quitar.textContent = 'Quitar';
        quitar.addEventListener('click', () => {
            lineas.delete(id);
            fila.remove();
            mostrarTotal();
        });
        fila.append(resumen, importe, quitar);

        function campo(nombre, valor) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'items[' + id + ']' + nombre;
            input.value = valor;
            fila.append(input);
        }

        campo('[producto_id]', productoId);
        campo('[cantidad]', cantidad);
        if (observaciones) campo('[observaciones]', observaciones);
        if (Array.isArray(salsas)) salsas.forEach(salsa => campo('[salsas][]', salsa));
        lineas.set(id, {productoId, precio, cantidad});
        lista.append(fila);
    }

    function seleccionarPromocion(id) {
        const promo = promociones[id];
        mensajeCombos.textContent = '';

        if (promo.tipo === 'precio_fijo') {
            const pendientes = promo.productos.map(producto => ({
                ...producto,
                faltan: producto.cantidad - lineasDe(producto.id).reduce((total, linea) => total + linea.cantidad, 0),
            })).filter(producto => producto.faltan > 0);
            const agotado = pendientes.find(producto => !catalogo.has(String(producto.id)));

            if (agotado) {
                mensajeCombos.textContent = 'No se puede agregar el combo porque ' + agotado.nombre + ' no está disponible.';
                return;
            }

            const nuevasLineas = pendientes.map(producto => ({
                productoId: String(producto.id),
                cantidad: producto.faltan,
            }));
            const ingredienteFaltante = faltante(calcularConsumo(nuevasLineas, calcularConsumo(lineas.values())));
            if (ingredienteFaltante) {
                mensajeCombos.textContent = 'No alcanza el inventario de ' + inventario[ingredienteFaltante].nombre + ' para agregar el combo.';
                return;
            }

            for (const producto of pendientes) {
                for (let restantes = producto.faltan; restantes > 0; restantes -= 50) {
                    agregar({producto_id: producto.id, cantidad: Math.min(restantes, 50)});
                }
            }
        }

        selector.value = id;
        mostrarTotal();
    }

    tarjetas.forEach(tarjeta => tarjeta.addEventListener('click', () => {
        productoActual = tarjeta.dataset;
        document.getElementById('modal-prod-nombre').textContent = productoActual.nombre + ' · ' + dinero(centavos(productoActual.precio));
        cantidadModal.value = '1';
        cantidadModal.max = Math.min(50, porcionesRestantes(productoActual.id, calcularConsumo(lineas.values())));
        observaciones.value = '';
        const checks = document.getElementById('modal-salsas-checks');
        checks.replaceChildren();
        const compatibles = productoActual.salsas.split(',');
        for (const salsa of salsas.filter(salsa => compatibles.includes(String(salsa.id)))) {
            const etiqueta = document.createElement('label');
            etiqueta.className = 'form-check d-block';
            const check = document.createElement('input');
            check.type = 'checkbox';
            check.className = 'form-check-input';
            check.value = salsa.id;
            etiqueta.append(check, salsa.nombre);
            checks.append(etiqueta);
        }
        document.getElementById('modal-salsas-lista').style.display = checks.children.length ? 'block' : 'none';
        bootstrap.Modal.getOrCreateInstance(modal).show();
    }));

    document.getElementById('btn-agregar-item').addEventListener('click', () => {
        if (!productoActual || !cantidadModal.reportValidity()) return;
        agregar({
            producto_id: productoActual.id,
            cantidad: cantidadModal.value,
            observaciones: observaciones.value,
            salsas: [...modal.querySelectorAll('input[type=checkbox]:checked')].map(check => check.value),
        });
        mostrarTotal();
        bootstrap.Modal.getInstance(modal).hide();
    });

    const anteriores = @js(old('items', $lineasGuardadas));
    Object.values(anteriores ?? {}).filter(linea => linea && typeof linea === 'object').forEach(agregar);
    botonesPromocion.forEach(boton => boton.addEventListener('click', () => seleccionarPromocion(boton.dataset.promocion)));
    document.getElementById('quitar-promocion')?.addEventListener('click', () => {
        selector.value = '';
        mensajeCombos.textContent = '';
        mostrarTotal();
    });
    if (selector && !promociones[selector.value]) selector.value = '';
    mostrarTotal();
})();
</script>
