<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tecnologia extends Model
{
    use SoftDeletes;

    protected $table = 'tecnologias';

    protected $fillable = [
        'nombre',
        'slug',
        'icono',
        'color',
        'estado',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
        ];
    }

    /**
     * Una tecnología puede pertenecer a muchas publicaciones.
     */
    public function publicaciones(): BelongsToMany
    {
        return $this->belongsToMany(Publicacion::class, 'publicacion_tecnologia');
    }

    /**
     * Una tecnología puede pertenecer a muchos proyectos.
     */
    public function proyectos(): BelongsToMany
    {
        return $this->belongsToMany(Proyecto::class, 'proyecto_tecnologia');
    }
}
