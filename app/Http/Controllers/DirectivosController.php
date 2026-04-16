<?php

namespace App\Http\Controllers;

use App\Models\Directivos;
use App\Models\Equipos;
use Illuminate\Http\Request;

class DirectivosController extends Controller
{
    public function index()
    {
        $directivos = Directivos::with('equipo')->paginate(10);
        return view('directivos.index', compact('directivos'));
    }

    public function create()
    {
        $equipos = Equipos::all();
        return view('directivos.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'puesto' => 'required|string|max:50',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100',
            'fk_equipo' => 'required|exists:equipos,id'
        ]);

        Directivos::create($request->all());

        return redirect()->route('directivos.index')
            ->with('success', 'Directivo creado exitosamente');
    }

    public function show(string $id)
    {
        $directivo = Directivos::with('equipo')->findOrFail($id);
        return view('directivos.show', compact('directivo'));
    }

    public function edit(string $id)
    {
        $directivo = Directivos::with('equipo')->findOrFail($id);
        $equipos = Equipos::all();

        return view('directivos.edit', compact('directivo', 'equipos'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'puesto' => 'required|string|max:50',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100',
            'fk_equipo' => 'required|exists:equipos,id'
        ]);

        $directivo = Directivos::findOrFail($id);
        $directivo->update($request->all());

        return redirect()->route('directivos.index')
            ->with('success', 'Directivo actualizado exitosamente');
    }

    public function destroy(string $id)
    {
        $directivo = Directivos::findOrFail($id);
        $directivo->delete();

        return redirect()->route('directivos.index')
            ->with('success', 'Directivo eliminado exitosamente');
    }
}