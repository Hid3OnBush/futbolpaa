<?php

namespace App\Http\Controllers;

use App\Models\Equipos;
use App\Models\Estadios;
use Illuminate\Http\Request;

class EquiposController extends Controller
{
    public function index()
    {
        $equipos = Equipos::with('estadio')->paginate(10);
        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $estadios = Estadios::all();
        return view('equipos.create', compact('estadios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:25',
            'poblacion' => 'required|integer',
            'fk_estadio' => 'nullable|exists:estadios,id',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'nombre' => $request->input('nombre'),
            'poblacion' => $request->input('poblacion'),
            'fk_estadio' => $request->input('fk_estadio'),
            'logo' => null
        ];

        if($request->hasFile('logo') && $request->file('logo')->isValid()){
            $data['logo'] = file_get_contents($request->file('logo')->getRealPath());
        }

        try {
            $equipo = Equipos::create($data);
            return redirect()->route('equipos.index')->with('success', 'Equipo creado exitosamente');
        } catch (\Exception $e) {
            \Log::error('Error al crear equipo: ' . $e->getMessage());
            \Log::error('Datos enviados: ' . json_encode($data));
            return back()->withInput()->withErrors(['error' => 'Error al crear el equipo: ' . $e->getMessage()]);
        }
    }

    public function show(string $id)
    {
        $equipo = Equipos::findOrFail($id);
        return view('equipos.show', compact('equipo'));
    }

    public function edit(string $id)
    {
        $equipo = Equipos::findOrFail($id);
        $estadios = Estadios::all();
        return view('equipos.edit', compact('equipo', 'estadios'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:25',
            'poblacion' => 'required|integer',
            'fk_estadio' => 'nullable|exists:estadios,id',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $equipo = Equipos::findOrFail($id);
        $data = [
            'nombre' => $request->input('nombre'),
            'poblacion' => $request->input('poblacion'),
            'fk_estadio' => $request->input('fk_estadio'),
        ];

        if($request->hasFile('logo') && $request->file('logo')->isValid()){
            $data['logo'] = file_get_contents($request->file('logo')->getRealPath());
        }

        try {
            $equipo->update($data);
            return redirect()->route('equipos.index')->with('success', 'Equipo actualizado exitosamente');
        } catch (\Exception $e) {
            \Log::error('Error al actualizar equipo: ' . $e->getMessage());
            \Log::error('Datos enviados: ' . json_encode($data));
            return back()->withInput()->withErrors(['error' => 'Error al actualizar el equipo: ' . $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        Equipos::findOrFail($id)->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado exitosamente');
    }

    public function getLogo(string $id)
    {
        $equipo = Equipos::findOrFail($id);

        if (!$equipo->logo) {
            return response()->view('errors.404', [], 404);
        }

        // Detectar el tipo de imagen
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_buffer($finfo, $equipo->logo);
        finfo_close($finfo);

        return response($equipo->logo)
            ->header('Content-Type', $mimeType)
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
