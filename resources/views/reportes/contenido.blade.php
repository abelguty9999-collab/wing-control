@if($resumen)
    <dl class="resumen row g-3 mb-4">
        @foreach($resumen as $etiqueta => $valor)
            <div class="dato col-6 col-md">
                <dt>{{ $etiqueta }}</dt>
                <dd class="fs-5 fw-bold mb-0">{{ $valor }}</dd>
            </div>
        @endforeach
    </dl>
@endif

@foreach($tablas as $tabla)
    <section class="card mb-3">
        <div class="card-body">
            <h2 class="h5 fw-bold mb-3">{{ $tabla['titulo'] }}</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            @foreach($tabla['columnas'] as $indice => $columna)
                                <th scope="col" @if(isset($tabla['anchos'][$indice])) style="width: {{ $tabla['anchos'][$indice] }}%" @endif>
                                    {{ $columna }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tabla['filas'] as $fila)
                            <tr>
                                @foreach($fila as $valor)
                                    <td>{{ $valor }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($tabla['columnas']) }}" class="text-muted">No hay registros para mostrar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endforeach
