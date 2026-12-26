<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Cotizacion;
use App\Models\Postulacion;
use App\Models\Producto;
use Laravel\Jetstream\Contracts\DeletesUsers;

class AdminController extends Controller
{
    public function index()
    {
        $user = User::count();

        $productos = Producto::count();

        $postulantes = Postulacion::where('estado', 'pendiente')->count();

        // Cotizaciones
        $pendientes = Cotizacion::where('estado', 'pendiente')->count();
        $enProceso = Cotizacion::where('estado', 'en_proceso')->count();
        $respondidas = Cotizacion::where('estado', 'respondida')->count();
        $cotizacionesRespondidas = $respondidas;
        $cotizacionesPendientes = $pendientes;

        // Productos por clasificación (para el bar chart horizontal)
        $clasificaciones = ['turck', 'banner', 'kubler', 'puls', 'otros'];

        $productoPorClasificacion = Producto::select(
                'clasificacion',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('clasificacion')
            ->pluck('total', 'clasificacion'); // clave => valor, listo para data_get

        $clasifData = collect($clasificaciones)->mapWithKeys(function ($clave) use ($productoPorClasificacion) {
            return [$clave => (int) data_get($productoPorClasificacion, $clave, 0)];
        });

        return view('admin.dashboard', compact(
            'user',
            'productos',
            'postulantes',
            'cotizacionesRespondidas',
            'cotizacionesPendientes',
            'pendientes',
            'enProceso',
            'respondidas',
            'clasifData'
        ));
    }
    public function usuarios()
    {
        // Trabajadores primero, luego clientes
        $usuarios = User::orderByRaw('rol IS NULL')->orderBy('name')->get();

        $cotizacionesPendientes = \App\Models\Cotizacion::where(
            'estado',
            'pendiente'
        )->count();

        return view('admin.usuarios.index', compact(
            'usuarios',
            'cotizacionesPendientes'
        ));
    }

    public function cambiarRol(Request $request, User $user)
    {
        $request->validate([
            'rol' => ['required', Rule::in([...array_keys(User::ROLES), 'usuario'])],
        ]);

        // Un admin no puede quitarse sus propios permisos
        if ($user->id === auth()->id() && $request->rol !== User::ROL_ADMIN) {
            return back()->with(
                'error',
                'No puedes quitarte tu propio rol de administrador.'
            );
        }

        // 'usuario' = cliente externo, se guarda como NULL
        $user->rol = $request->rol === 'usuario' ? null : $request->rol;
        $user->save();

        return back()->with(
            'success',
            $user->name . ' ahora tiene el rol: ' . $user->nombreRol() . '.'
        );
    }

    public function eliminarUsuario(User $user, DeletesUsers $deleter)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta desde aquí.');
        }

        // Evita borrar a un trabajador por accidente: primero un admin le quita el rol
        if ($user->esTrabajador()) {
            return back()->with(
                'error',
                $user->name . ' es parte del equipo (' . $user->nombreRol() . '). '
                . 'Un administrador debe cambiarlo a Usuario antes de eliminarlo.'
            );
        }

        $nombre = $user->name;

        DB::transaction(function () use ($user, $deleter) {
            // Cierra cualquier sesión abierta del usuario
            if (config('session.driver') === 'database') {
                DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }
            $deleter->delete($user);
        });

        return back()->with('success', 'El usuario ' . $nombre . ' fue eliminado.');
    }

    public function perfil()
    {
        $cotizacionesPendientes = \App\Models\Cotizacion::where(
            'estado',
            'pendiente'
        )->count();

        return view('admin.perfil.index', compact(
            'cotizacionesPendientes'
        ));
    }

    public function actualizarPerfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('photo')) {
            $user->updateProfilePhoto($request->file('photo'));
        }

        $user->save();

        return back()->with(
            'success',
            'Tu perfil se actualizó correctamente.'
        );
    }
}
