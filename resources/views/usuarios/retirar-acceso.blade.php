@if($usuario->id !== auth()->id())
    @if($usuario->tieneOperaciones())
        @if($usuario->activo)
            <form method="POST" action="{{ route('usuarios.desactivar', $usuario) }}" class="d-inline"
                  onsubmit="return confirm('¿Desactivar esta cuenta? Se conservará su historial.')">
                @csrf @method('PATCH')
                <button class="btn btn-outline-danger btn-sm" type="submit">Desactivar</button>
            </form>
        @endif
        <div class="small text-muted text-wrap mt-1">Cuenta con historial</div>
    @else
        <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" class="d-inline"
              onsubmit="return confirm('¿Eliminar esta cuenta definitivamente?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button>
        </form>
    @endif
@endif
