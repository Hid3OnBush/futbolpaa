<?php

namespace App\Http\Controllers;

use App\Models\Amonestaciones;
use App\Models\Partidos;
use App\Models\Jugadores;
use Illuminate\Http\Request;

class AmonestacionesController extends Controller
{
    public function index()
    {
        $amonestaciones = Amonestaciones::with([
            'partido.equipoLocal',
            'partido.equipoVisitante',
            'jugador.equipo'
        ])->paginate(10);

        return view('amonestaciones.index', compact('amonestaciones'));
    }

    public function create()
    {
        $partidos = Partidos::with('equipoLocal', 'equipoVisitante')->get();
        $jugadores = Jugadores::with('equipo')->get();

        return view('amonestaciones.create', compact('partidos', 'jugadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fk_partido' => 'required|exists:partidos,id',
            'fk_jugador' => 'required|exists:jugadores,id',
            'tipo_tarjeta' => 'required|in:Amarilla,Roja',
            'minuto' => 'required|integer|min:0|max:120',
            'motivo' => 'nullable|string|max:255',
            'sancion' => 'nullable|string|max:255'
        ]);

        Amonestaciones::create($request->all());

        return redirect()->route('amonestaciones.index')
            ->with('success', 'Amonestación registrada exitosamente');
    }

    public function show(string $id)
    {
        $amonestacion = Amonestaciones::with([
            'partido.equipoLocal',
            'partido.equipoVisitante',
            'jugador.equipo'
        ])->findOrFail($id);

        return view('amonestaciones.show', compact('amonestacion'));
    }

    public function edit(string $id)
    {
        $amonestacion = Amonestaciones::findOrFail($id);
        $partidos = Partidos::with('equipoLocal', 'equipoVisitante')->get();
        $jugadores = Jugadores::with('equipo')->get();

        return view('amonestaciones.edit', compact('amonestacion', 'partidos', 'jugadores'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'fk_partido' => 'required|exists:partidos,id',
            'fk_jugador' => 'required|exists:jugadores,id',
            'tipo_tarjeta' => 'required|in:Amarilla,Roja',
            'minuto' => 'required|integer|min:0|max:120',
            'motivo' => 'nullable|string|max:255',
            'sancion' => 'nullable|string|max:255'
        ]);

        $amonestacion = Amonestaciones::findOrFail($id);
        $amonestacion->update($request->all());

        return redirect()->route('amonestaciones.index')
            ->with('success', 'Amonestación actualizada exitosamente');
    }

    public function destroy(string $id)
    {
        $amonestacion = Amonestaciones::findOrFail($id);
        $amonestacion->delete();

        return redirect()->route('amonestaciones.index')
            ->with('success', 'Amonestación eliminada exitosamente');
    }
}