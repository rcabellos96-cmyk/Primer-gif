<?php

namespace App\Http\Controllers;

use App\Models\Publicacion;
use App\Models\Categoria;
use App\Models\Tecnologia;
use Illuminate\Http\Request;
use App\Http\Requests\StorePublicacionRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PublicacionController extends Controller
{
    /**
     * Genera un reporte PDF de las publicaciones.
     */
    public function reporte(Request $request)
    {
        $search = $request->query('search');
        $tipo = $request->query('tipo');
        $categoria_id = $request->query('categoria_id');

        $publicaciones = Publicacion::when($search, function ($query, $search) {
                $query->where('titulo', 'like', "%{$search}%");
            })
            ->when($tipo, function ($query, $tipo) {
                $query->where('tipo', $tipo);
            })
            ->when($categoria_id, function ($query, $categoria_id) {
                $query->where('categoria_id', $categoria_id);
            })
            ->latest()
            ->get();

        $pdf = Pdf::loadView('reports.publicaciones', compact('publicaciones'))
            ->setPaper('letter');

        return $pdf->stream('reporte-publicaciones.pdf');
    }

    /**
     * Muestra la lista de videos activos (bodas).
     */
    public function bodas()
    {
        $publicaciones = Publicacion::where('estado', true)
            ->where('tipo', 'video') 
            ->latest()
            ->get();
            
        return view('bodas', compact('publicaciones'));
    }

    /**
     * Muestra la lista de fotos y documentos activos (eventos).
     */
    public function eventos()
    {
        $publicaciones = Publicacion::where('estado', true)
            ->whereIn('tipo', ['imagen', 'pdf'])
            ->latest()
            ->get();
            
        return view('eventos', compact('publicaciones'));
    }

    /**
     * Guarda una nueva publicación desde el administrador.
     */
    public function store(StorePublicacionRequest $request)
    {
        $data = $request->validated();
        
        // Generar Slug
        $data['slug'] = Str::slug($data['titulo']) . '-' . Str::random(5);
        $data['user_id'] = auth()->id();
        
        // Manejar subida de archivo
        if ($request->hasFile('archivo')) {
            $path = $request->file('archivo')->store('publicaciones', 'public');
            $data['archivo'] = $path;
            
            // Si es imagen, también podemos usarla como portada
            if ($data['tipo'] === 'imagen') {
                $data['imagen_portada'] = $path;
            }
        }

        $publicacion = Publicacion::create($data);

        return redirect()->back()->with('success', 'Publicación creada exitosamente.');
    }

    public function edit(Publicacion $publicacion)
    {
        return response()->json([
            'publicacion' => $publicacion
        ]);
    }

    public function update(\App\Http\Requests\UpdatePublicacionRequest $request, Publicacion $publicacion)
    {
        $data = $request->validated();

        if ($request->hasFile('archivo')) {
            if ($publicacion->archivo) {
                Storage::disk('public')->delete($publicacion->archivo);
            }
            $path = $request->file('archivo')->store('publicaciones', 'public');
            $data['archivo'] = $path;
            
            if ($data['tipo'] === 'imagen') {
                $data['imagen_portada'] = $path;
            }
        }

        $publicacion->update($data);

        return redirect()->back()->with('success', 'Publicación actualizada exitosamente.');
    }

    public function destroy(Publicacion $publicacion)
    {
        $publicacion->update(['estado' => false]);
        return redirect()->back()->with('success', 'Publicación desactivada correctamente.');
    }

    public function toggleStatus(Publicacion $publicacion)
    {
        $publicacion->update(['estado' => !$publicacion->estado]);
        return redirect()->back()->with('success', 'Estado actualizado correctamente.');
    }
}
