<?php

namespace App\Http\Controllers;

use App\Models\Goles;
use App\Models\Partidos;
use App\Models\Jugadores;
use Illuminate\Http\Request;

class GolesController extends Controller
{
    public function index()
    {
        $goles = Goles::with([
            'partido.equipoLocal',
            'partido.equipoVisitante',
            'jugador.equipo'
        ])->paginate(10);

        return view('goles.index', compact('goles'));
    }

    public function create()
    {
        $partidos = Partidos::with('equipoLocal', 'equipoVisitante')->get();
        $jugadores = Jugadores::with('equipo')->get();

        return view('goles.create', compact('partidos', 'jugadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fk_partido' => 'required|exists:partidos,id',
            'fk_jugador' => 'required|exists:jugadores,id',
            'minuto' => 'required|integer|min:0|max:120',
            'tipo' => 'required|in:Jugada,Penal,Tiro Libre,Autogol'
        ]);

        Goles::create($request->all());

        return redirect()->route('goles.index')
            ->with('success', 'Gol registrado exitosamente');
    }

    public function show(string $id)
    {
        $gol = Goles::with([
            'partido.equipoLocal',
            'partido.equipoVisitante',
            'jugador.equipo'
        ])->findOrFail($id);

        return view('goles.show', compact('gol'));
    }

    public function edit(string $id)
    {
        $gol = Goles::findOrFail($id);
        $partidos = Partidos::with('equipoLocal', 'equipoVisitante')->get();
        $jugadores = Jugadores::with('equipo')->get();

        return view('goles.edit', compact('gol', 'partidos', 'jugadores'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'fk_partido' => 'required|exists:partidos,id',
            'fk_jugador' => 'required|exists:jugadores,id',
            'minuto' => 'required|integer|min:0|max:120',
            'tipo' => 'required|in:Jugada,Penal,Tiro Libre,Autogol'
        ]);

        $gol = Goles::findOrFail($id);
        $gol->update($request->all());

        return redirect()->route('goles.index')
            ->with('success', 'Gol actualizado exitosamente');
    }

    public function destroy(string $id)
    {
        $gol = Goles::findOrFail($id);
        $gol->delete();

        return redirect()->route('goles.index')
            ->with('success', 'Gol eliminado exitosamente');
    }
}