<?php

namespace App\Http\Controllers;

use App\Models\Participaciones;
use App\Models\Partidos;
use App\Models\Jugadore;
use Illuminate\Http\Request;

class ParticipacionesController extends Controller
{
    public function index()
    {
        $participaciones = Participaciones::with('partido', 'jugador')->paginate(10);
        return view('participaciones.index', compact('participaciones'));
    }

    public function create()
    {
        $partidos = Partidos::all();
        $jugadores = Jugadore::all();
        return view('participaciones.create', compact('partidos', 'jugadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fk_partido' => 'required|exists:partidos,id',
            'fk_jugador' => 'required|exists:jugadores,id',
            'titular' => 'required|boolean',
            'minutos_entrada' => 'nullable|integer|min:0|max:120',
            'minutos_salida' => 'nullable|integer|min:0|max:120'
        ]);

        Participaciones::create($request->all());
        return redirect()->route('participaciones.index')->with('success', 'Participación registrada exitosamente');
    }

    public function show(string $id)
    {
        $participacion = Participaciones::with('partido', 'jugador')->findOrFail($id);
        return view('participaciones.show', compact('participacion'));
    }

    public function edit(string $id)
    {
        $participacion = Participaciones::findOrFail($id);
        $partidos = Partidos::all();
        $jugadores = Jugadore::all();
        return view('participaciones.edit', compact('participacion', 'partidos', 'jugadores'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'fk_partido' => 'required|exists:partidos,id',
            'fk_jugador' => 'required|exists:jugadores,id',
            'titular' => 'required|boolean',
            'minutos_entrada' => 'nullable|integer|min:0|max:120',
            'minutos_salida' => 'nullable|integer|min:0|max:120'
        ]);

        Participaciones::findOrFail($id)->update($request->all());
        return redirect()->route('participaciones.index')->with('success', 'Participación actualizada exitosamente');
    }

    public function destroy(string $id)
    {
        Participaciones::findOrFail($id)->delete();
        return redirect()->route('participaciones.index')->with('success', 'Participación eliminada exitosamente');
    }
}
