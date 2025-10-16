<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Nombre correcto de la tabla
    protected $table = 'productos';

    // Campos asignables en masa
    protected $fillable = [
        'categoria_id',
        'nombre',
        'codigo',
        'precio',
        'stock',
        'activo',
        'descripcion',
    ];

    // Relación con Categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
