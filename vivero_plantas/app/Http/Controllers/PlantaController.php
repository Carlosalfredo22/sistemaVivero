<?php

namespace App\Http\Controllers;

use App\Models\Planta;
use App\Models\Tipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class PlantaController extends Controller
{
    public function index()
    {
        $plantas = Planta::with('tipo')->get();
        return view('plantas.index', compact('plantas'));
    }

    public function create()
    {
        $tipos = Tipo::all();
        return view('plantas.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'parte_usada' => 'required|string|max:255',
            'uso_medicinal' => 'nullable|string|max:255',
            'uso_comestible' => 'nullable|string|max:255',
            'tipo_id' => 'required|exists:tipos,id',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            // Guarda la imagen en storage/app/public/plantas
            $path = $request->file('imagen')->store('plantas', 'public');
            $validated['imagen'] = $path;
        }

        Planta::create($validated);

        return redirect()->route('plantas.index')->with('success', 'Planta creada correctamente.');
    }


    public function show(Planta $planta)
    {
        return view('plantas.show', compact('planta'));
    }

    public function edit(Planta $planta)
    {
        $tipos = Tipo::all();
        return view('plantas.edit', compact('planta', 'tipos'));
    }

    public function update(Request $request, Planta $planta)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'parte_usada' => 'required|string|max:255',
            'uso_medicinal' => 'nullable|string|max:255',
            'uso_comestible' => 'nullable|string|max:255',
            'tipo_id' => 'required|exists:tipos,id',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('plantas', 'public');
            $validated['imagen'] = $path;
        }

        $planta->update($validated);

        return redirect()->route('plantas.index')->with('success', 'Planta actualizada correctamente.');
    }

    public function destroy(Planta $planta)
    {
        if ($planta->imagen && Storage::disk('public')->exists($planta->imagen)) {
            Storage::disk('public')->delete($planta->imagen);
        }
        // Eliminar el registro de la base de datos
        $planta->delete();

        return redirect()->route('plantas.index')->with('success', 'Planta eliminada correctamente.');
    }

}
