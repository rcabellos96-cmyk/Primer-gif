<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicacionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bodas', [PublicacionController::class, 'bodas'])->name('bodas');
Route::get('/eventos', [PublicacionController::class, 'eventos'])->name('eventos');

Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    $search = $request->query('search');
    $tipo = $request->query('tipo');
    $categoria_id = $request->query('categoria_id');

    $publicaciones = \App\Models\Publicacion::with('user')
        ->when($search, function ($query, $search) {
            $query->where('titulo', 'like', "%{$search}%");
        })
        ->when($tipo, function ($query, $tipo) {
            $query->where('tipo', $tipo);
        })
        ->when(!empty($categoria_id), function ($query) use ($categoria_id) {
            $query->where('categoria_id', $categoria_id);
        })
        ->latest()
        ->paginate(3, ['*'], 'pubs_page')
        ->withQueryString();

    $proyectos = \App\Models\Proyecto::with('user')
        ->when($search, function ($query, $search) {
            $query->where('titulo', 'like', "%{$search}%");
        })
        ->when($tipo, function ($query, $tipo) {
            $query->whereRaw('1 = 0'); 
        })
        ->when(!empty($categoria_id), function ($query) use ($categoria_id) {
            $query->where('categoria_id', $categoria_id);
        })
        ->latest()
        ->paginate(3, ['*'], 'proys_page')
        ->withQueryString();

    $categorias = \App\Models\Categoria::orderBy('nombre')->get();

    // Chart & Stats Data Aggregation
    $stats = [
        'total_pubs' => \App\Models\Publicacion::count(),
        'total_vistas' => \App\Models\Publicacion::sum('vistas'),
        'total_users' => \App\Models\User::count(),
        'total_proyectos' => \App\Models\Proyecto::count(),
    ];

    $recentActivity = collect()
        ->concat(\App\Models\Publicacion::latest()->take(5)->get()->map(fn($item) => [
            'type' => 'publicacion',
            'title' => $item->titulo,
            'time' => $item->created_at,
            'icon' => 'fa-clapperboard',
            'color' => '#CC0000'
        ]))
        ->concat(\App\Models\Proyecto::latest()->take(5)->get()->map(fn($item) => [
            'type' => 'proyecto',
            'title' => $item->titulo,
            'time' => $item->created_at,
            'icon' => 'fa-folder-open',
            'color' => '#f1c40f'
        ]))
        ->concat(\App\Models\User::latest()->take(5)->get()->map(fn($item) => [
            'type' => 'usuario',
            'title' => 'Nuevo usuario: ' . $item->name,
            'time' => $item->created_at,
            'icon' => 'fa-user-plus',
            'color' => '#3498db'
        ]))
        ->sortByDesc('time')
        ->take(5);

    $chartData = [
        'tipos' => \App\Models\Publicacion::selectRaw('tipo, count(*) as total, sum(vistas) as vistas')
            ->groupBy('tipo')
            ->get()
    ];

    return view('dashboard', compact('publicaciones', 'proyectos', 'categorias', 'chartData', 'stats', 'recentActivity'));
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::post('/users', [\App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}/toggle-admin', [\App\Http\Controllers\UserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::delete('/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/publicaciones/reporte', [PublicacionController::class, 'reporte'])->name('publicaciones.reporte');
    Route::post('/publicaciones', [PublicacionController::class, 'store'])->name('publicaciones.store');
    Route::get('/publicaciones/{publicacion}/edit', [PublicacionController::class, 'edit'])->name('publicaciones.edit');
    Route::patch('/publicaciones/{publicacion}', [PublicacionController::class, 'update'])->name('publicaciones.update');
    Route::delete('/publicaciones/{publicacion}', [PublicacionController::class, 'destroy'])->name('publicaciones.destroy');
    Route::patch('/publicaciones/{publicacion}/toggle', [PublicacionController::class, 'toggleStatus'])->name('publicaciones.toggle');

    Route::post('/proyectos', [\App\Http\Controllers\ProyectoController::class, 'store'])->name('proyectos.store');
    Route::get('/proyectos/{proyecto}/edit', [\App\Http\Controllers\ProyectoController::class, 'edit'])->name('proyectos.edit');
    Route::patch('/proyectos/{proyecto}', [\App\Http\Controllers\ProyectoController::class, 'update'])->name('proyectos.update');
    Route::delete('/proyectos/{proyecto}', [\App\Http\Controllers\ProyectoController::class, 'destroy'])->name('proyectos.destroy');
    Route::patch('/proyectos/{proyecto}/toggle', [\App\Http\Controllers\ProyectoController::class, 'toggleStatus'])->name('proyectos.toggle');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
