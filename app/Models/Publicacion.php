<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Publicacion extends Model
{
    use SoftDeletes;

    protected $table = 'publicaciones';

    protected $fillable = [
        'user_id',
        'categoria_id',
        'titulo',
        'slug',
        'descripcion',
        'tipo',
        'archivo',
        'imagen_portada',
        'estado',
        'vistas',
        'publicado_en',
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
            'vistas' => 'integer',
            'publicado_en' => 'datetime',
        ];
    }

    /**
     * Una publicación pertenece a un usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Una publicación pertenece a una categoría.
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Una publicación puede tener muchas tecnologías.
     */
    public function tecnologias(): BelongsToMany
    {
        return $this->belongsToMany(Tecnologia::class, 'publicacion_tecnologia');
    }
}
