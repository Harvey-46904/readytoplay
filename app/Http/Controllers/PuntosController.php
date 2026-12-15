<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MovimientoPunto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PuntosController extends Controller
{
    public function index(Request $request)
    {
        $usuarios = User::query()
            ->when($request->buscar, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->buscar . '%')
                    ->orWhere('email', 'like', '%' . $request->buscar . '%');
            })
            ->orderBy('name')
            ->paginate(15);

        return view('vendor.voyager.puntos.index', compact('usuarios'));
    }

    public function asignar(Request $request, $usuario)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1|max:10000',
            'motivo' => 'nullable|string|max:150',
        ]);

        DB::transaction(function () use ($request, $usuario) {

            $user = User::whereKey($usuario)
                ->lockForUpdate()
                ->firstOrFail();

            $user->increment('puntos', $request->cantidad);

            MovimientoPunto::create([
                'user_id' => $user->id,
                'administrador_id' => auth()->id(),
                'cantidad' => $request->cantidad,
                'tipo' => 'asignacion',
                'motivo' => $request->motivo ?? 'Asignación manual',
            ]);
        });

        return back()->with('success', 'Puntos asignados correctamente.');
    }

    public function historial($usuario)
    {
        $user = User::findOrFail($usuario);

        $movimientos = MovimientoPunto::where('user_id', $user->id)
            ->with('administrador')
            ->latest()
            ->paginate(20);

        return view('vendor.voyager.puntos.historial', compact(
            'user',
            'movimientos'
        ));
    }
}