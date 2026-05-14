<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Http\Requests\UpdateProyectoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProyectoController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|string',
            'imagen' => 'required|image|max:2048',
            'enlace' => 'nullable|url',
            'estado' => 'required|boolean',
        ]);

        $data['slug'] = Str::slug($data['titulo']) . '-' . Str::random(5);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('proyectos', 'public');
        }

        $proyecto = Proyecto::create($data);

        return redirect()->back()->with('success', 'Proyecto creado exitosamente.');
    }

    public function edit(Proyecto $proyecto)
    {
        return response()->json([
            'proyecto' => $proyecto
        ]);
    }

    public function update(UpdateProyectoRequest $request, Proyecto $proyecto)
    {
        $data = $request->validated();

        if ($request->hasFile('imagen')) {
            if ($proyecto->imagen) {
                Storage::disk('public')->delete($proyecto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('proyectos', 'public');
        }

        $proyecto->update($data);

        return redirect()->back()->with('success', 'Proyecto actualizado exitosamente.');
    }

    public function destroy(Proyecto $proyecto)
    {
        $proyecto->update(['estado' => false]);
        return redirect()->back()->with('success', 'Proyecto desactivado correctamente.');
    }

    public function toggleStatus(Proyecto $proyecto)
    {
        $proyecto->update(['estado' => !$proyecto->estado]);
        return redirect()->back()->with('success', 'Estado actualizado correctamente.');
    }
}
