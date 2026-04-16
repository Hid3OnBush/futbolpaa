<?php

namespace App\Http\Controllers;

use App\Models\Estadios;
use Illuminate\Http\Request;

class EstadiosController extends Controller
{
    public function index()
    {
        $estadios = Estadios::paginate(10);
        return view('estadios.index', compact('estadios'));
    }

    public function create()
    {
        return view('estadios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'lugar' => 'required|string|max:200',
            'capacidad' => 'required|integer',
            'clima' => 'nullable|string|max:50'
        ]);

        Estadios::create($request->all());
        return redirect()->route('estadios.index')->with('success', 'Estadio creado exitosamente');
    }

    public function show(string $id)
    {
        $estadio = Estadios::findOrFail($id);
        return view('estadios.show', compact('estadio'));
    }

    public function edit(string $id)
    {
        $estadio = Estadios::findOrFail($id);
        return view('estadios.edit', compact('estadio'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'lugar' => 'required|string|max:200',
            'capacidad' => 'required|integer',
            'clima' => 'nullable|string|max:50'
        ]);

        Estadios::findOrFail($id)->update($request->all());
        return redirect()->route('estadios.index')->with('success', 'Estadio actualizado exitosamente');
    }

    public function destroy(string $id)
    {
        Estadios::findOrFail($id)->delete();
        return redirect()->route('estadios.index')->with('success', 'Estadio eliminado exitosamente');
    }
}
