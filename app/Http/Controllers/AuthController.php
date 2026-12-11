<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ─── Mostrar formulario de login ──────────────────────────────────────────

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegistration()
    {
        return view('auth.login', ['esRegistro' => true, 'roles' => User::ROLES]);
    }

    public function register(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'rol' => ['required', 'string', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'string', 'confirmed', Password::min(8), 'max:72'],
        ], [
            'name.required' => 'Ingresa tu nombre.',
            'name.max' => 'El nombre debe tener como máximo 100 caracteres.',
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.max' => 'El correo debe tener como máximo 255 caracteres.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'rol.required' => 'Elige un rol para tu cuenta.',
            'rol.in' => 'Elige Administrador, Mesero o Cocina.',
            'password.required' => 'Ingresa una contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.max' => 'La contraseña debe tener como máximo 72 caracteres.',
        ]);

        try {
            $usuario = User::create($datos + ['activo' => true]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'email' => 'Este correo electrónico ya está registrado.',
            ]);
        }

        Auth::login($usuario);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()->route('inicio')
            ->with('success', "Cuenta creada. Bienvenido, {$usuario->name}.");
    }

    // ─── Procesar inicio de sesión ────────────────────────────────────────────

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email'    => 'required|email|max:255',
            'password' => 'required|string',
        ], [
            'email.required'    => 'El correo electrónico es obligatorio.',
            'email.email'       => 'Ingresa un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $correo = $credenciales['email'];
        $credenciales['email'] = fn ($consulta) => $consulta
            ->whereRaw('LOWER(email) = ?', [Str::lower($correo)])
            ->orderByRaw('CASE WHEN email = ? THEN 0 ELSE 1 END', [$correo])
            ->orderBy('id');

        if (Auth::attempt($credenciales, $request->boolean('recordar'))) {
            $user = Auth::user();

            if (!$user->activo) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withInput($request->only('email'))
                    ->with('error', 'Tu cuenta está inactiva. Contacta al administrador para activarla.');
            }

            $request->session()->regenerate();
            $request->session()->forget('url.intended');

            return redirect()->route('inicio')
                ->with('success', "Bienvenido, {$user->name}.");
        }

        return redirect()->route('login')
            ->withInput($request->only('email', 'recordar'))
            ->with('error', 'Correo o contraseña incorrectos.');
    }

    // ─── Cerrar sesión ────────────────────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}
