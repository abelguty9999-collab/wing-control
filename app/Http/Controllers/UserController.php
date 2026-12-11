<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $rol    = $request->input('rol');

        $usuarios = User::query()
            ->withExists(['pedidos', 'ventas', 'movimientosInventario'])
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $q->whereLike('name', "%{$buscar}%")->orWhereLike('email', "%{$buscar}%");
            }))
            ->when($rol, fn ($q) => $q->where('rol', $rol))
            ->orderBy('rol')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('usuarios.index', compact('usuarios', 'buscar', 'rol'));
    }

    public function create()
    {
        $roles = User::ROLES;
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'rol'      => ['required', Rule::in(array_keys(User::ROLES))],
            'activo'   => 'required|boolean',
        ], $this->mensajes());

        // El campo password ya se hashea automáticamente por el cast 'hashed'
        User::create($datos);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function show(User $usuario)
    {
        $usuario->loadExists(['pedidos', 'ventas', 'movimientosInventario']);

        return view('usuarios.show', compact('usuario'));
    }

    public function edit(User $usuario)
    {
        // Protección: no se puede editar al admin principal desde aquí si eres el mismo
        $roles = User::ROLES;
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, User $usuario)
    {
        $reglas = [
            'name'   => 'required|string|max:100',
            'email'  => ['required', 'email', Rule::unique('users', 'email')->ignore($usuario->id)],
            'rol'    => ['required', Rule::in(array_keys(User::ROLES))],
            'activo' => 'required|boolean',
        ];

        // La contraseña es opcional al editar: solo se actualiza si se proporciona
        if ($request->filled('password')) {
            $reglas['password'] = ['confirmed', Password::min(8)];
        }

        $datos = $request->validate($reglas, $this->mensajes());

        // Si no se envió contraseña, la eliminamos del array para no sobreescribir
        if (!$request->filled('password')) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        // No se puede eliminar al propio usuario logueado
        if ($usuario->id === auth()->id()) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $eliminado = DB::transaction(function () use ($usuario) {
            $usuario = User::lockForUpdate()->findOrFail($usuario->id);

            return !$usuario->tieneOperaciones() && $usuario->delete();
        });

        if (!$eliminado) {
            return redirect()->route('usuarios.index')
                ->with('error', 'Esta cuenta tiene operaciones registradas. Selecciona Desactivar para retirarle el acceso.');
        }

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }

    public function desactivar(User $usuario)
    {
        if ($usuario->id === auth()->id()) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes desactivar la cuenta con la que iniciaste sesión.');
        }

        $usuario->update(['activo' => false]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Cuenta desactivada. Se conservaron sus operaciones.');
    }

    private function mensajes(): array
    {
        return [
            'name.required'      => 'El nombre es obligatorio.',
            'name.max'           => 'El nombre no puede superar los 100 caracteres.',
            'email.required'     => 'El correo electrónico es obligatorio.',
            'email.email'        => 'Ingresa un correo electrónico válido.',
            'email.unique'       => 'Este correo ya está registrado.',
            'password.required'  => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'rol.required'       => 'Debes seleccionar un rol.',
            'rol.in'             => 'El rol seleccionado no es válido.',
            'activo.required'    => 'Debes indicar el estado del usuario.',
        ];
    }
}
