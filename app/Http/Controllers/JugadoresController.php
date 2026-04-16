<?php

namespace App\Http\Controllers;

use App\Models\Jugadores;
use App\Models\Equipos;
use Illuminate\Http\Request;

class JugadoresController extends Controller
{
    public function index()
    {
        $jugadores = Jugadores::with('equipo')->paginate(10);
        return view('jugadores.index', compact('jugadores'));
    }

    public function create()
    {
        $equipos = Equipos::all();

        return view('jugadores.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:25',
            's_nombre' => 'nullable|string|max:25',
            'ap_pat' => 'required|string|max:25',
            'ap_mat' => 'nullable|string|max:25',
            'genero' => 'required|in:M,F',
            'fecha_nac' => 'required|date',
            'nacionalidad' => 'required|string|max:30',
            'puesto' => 'required|in:Portero,Defensa,Mediocampista,Delantero,DT',
            'fk_equipo' => 'required|exists:equipos,id'
        ]);

        Jugadores::create($request->all());

        return redirect()->route('jugadores.index')
            ->with('success', 'Jugador creado exitosamente');
    }

    public function show(string $id)
    {
        $jugador = Jugadores::with('equipo')->findOrFail($id);
        return view('jugadores.show', compact('jugador'));
    }

    public function edit(string $id)
    {
        $jugador = Jugadores::findOrFail($id);
        $equipos = Equipos::all();

        return view('jugadores.edit', compact('jugador', 'equipos'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:25',
            's_nombre' => 'nullable|string|max:25',
            'ap_pat' => 'required|string|max:25',
            'ap_mat' => 'nullable|string|max:25',
            'genero' => 'required|in:M,F',
            'fecha_nac' => 'required|date',
            'nacionalidad' => 'required|string|max:30',
            'puesto' => 'required|in:Portero,Defensa,Mediocampista,Delantero,DT',
            'fk_equipo' => 'required|exists:equipos,id'
        ]);

        $jugador = Jugadores::findOrFail($id);
        $jugador->update($request->all());

        return redirect()->route('jugadores.index')
            ->with('success', 'Jugador actualizado exitosamente');
    }

    public function destroy(string $id)
    {
        $jugador = Jugadores::findOrFail($id);
        $jugador->delete();

        return redirect()->route('jugadores.index')
            ->with('success', 'Jugador eliminado exitosamente');
    }
}