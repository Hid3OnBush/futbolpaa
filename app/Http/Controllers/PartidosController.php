<?php

namespace App\Http\Controllers;

use App\Models\Partidos;
use App\Models\Equipos;
use App\Models\Estadios;
use Illuminate\Http\Request;

class PartidosController extends Controller
{
    public function index()
    {
        $partidos = Partidos::with('equipoLocal', 'equipoVisitante', 'estadio')
            ->paginate(10);

        return view('partidos.index', compact('partidos'));
    }

    public function create()
    {
        $equipos = Equipos::all();
        $estadios = Estadios::all();

        return view('partidos.create', compact('equipos', 'estadios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'fk_equipo_local' => 'required|exists:equipos,id|different:fk_equipo_visitante',
            'fk_equipo_visitante' => 'required|exists:equipos,id',
            'fk_estadio' => 'required|exists:estadios,id',
            'clima_partido' => 'nullable|string|max:100',
            'estado' => 'required|in:programado,jugado,cancelado,pospuesto',
            'motivo_cancelacion' => 'nullable|string|max:255|required_if:estado,cancelado',
        ]);

        Partidos::create($request->all());

        return redirect()->route('partidos.index')
            ->with('success', 'Partido creado exitosamente');
    }

    public function show(string $id)
    {
        $partido = Partidos::with('equipoLocal', 'equipoVisitante', 'estadio')
            ->findOrFail($id);

        $goles = $partido->goles()
            ->join('jugadores as j', 'goles.fk_jugador', '=', 'j.id')
            ->select(
                'goles.id',
                'goles.minuto',
                'goles.tipo',
                'goles.fk_jugador',
                'j.nombre',
                'j.s_nombre',
                'j.ap_pat',
                'j.ap_mat',
                'j.fk_equipo'
            )
            ->orderBy('goles.minuto', 'asc')
            ->get();

        $amonestaciones = $partido->amonestaciones()
            ->join('jugadores as j', 'amonestaciones.fk_jugador', '=', 'j.id')
            ->select(
                'amonestaciones.id',
                'amonestaciones.tipo_tarjeta',
                'amonestaciones.minuto',
                'amonestaciones.motivo',
                'amonestaciones.sancion',
                'j.nombre',
                'j.s_nombre',
                'j.ap_pat',
                'j.ap_mat',
                'j.fk_equipo'
            )
            ->orderBy('amonestaciones.minuto', 'asc')
            ->get();

        $golesLocal = $goles->where('fk_equipo', $partido->fk_equipo_local)->count();
        $golesVisitante = $goles->where('fk_equipo', $partido->fk_equipo_visitante)->count();

        return view('partidos.show', compact(
            'partido',
            'goles',
            'amonestaciones',
            'golesLocal',
            'golesVisitante'
        ));
    }

    public function edit(string $id)
    {
        $partido = Partidos::findOrFail($id);
        $equipos = Equipos::all();
        $estadios = Estadios::all();

        return view('partidos.edit', compact('partido', 'equipos', 'estadios'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'fecha' => 'required|date',
            'fk_equipo_local' => 'required|exists:equipos,id|different:fk_equipo_visitante',
            'fk_equipo_visitante' => 'required|exists:equipos,id',
            'fk_estadio' => 'required|exists:estadios,id',
            'clima_partido' => 'nullable|string|max:100',
            'estado' => 'required|in:programado,jugado,cancelado,pospuesto',
            'motivo_cancelacion' => 'nullable|string|max:255|required_if:estado,cancelado',
        ]);

        $partido = Partidos::findOrFail($id);
        $partido->update($request->all());

        return redirect()->route('partidos.index')
            ->with('success', 'Partido actualizado exitosamente');
    }

    public function destroy(string $id)
    {
        $partido = Partidos::findOrFail($id);
        $partido->delete();

        return redirect()->route('partidos.index')
            ->with('success', 'Partido eliminado exitosamente');
    }
}