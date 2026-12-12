<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('area')->orderBy('rol')->orderBy('name')->get();
        $areas = Area::all();

        return view('admin.usuarios', compact('usuarios', 'areas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'rol' => 'required|in:solicitante,agente,tecnico,admin',
            'area_id' => 'nullable|exists:areas,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'rol' => $validated['rol'],
            'area_id' => $validated['rol'] === 'tecnico' ? $validated['area_id'] : null,
        ]);

        return back()->with('success', 'Usuario creado correctamente.');
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'rol' => 'required|in:solicitante,agente,tecnico,admin',
            'area_id' => 'nullable|exists:areas,id',
        ]);

        $user->update([
            'rol' => $validated['rol'],
            'area_id' => $validated['rol'] === 'tecnico' ? $validated['area_id'] : null,
        ]);

        return back()->with('success', "Rol actualizado para {$user->name}.");
    }
}
