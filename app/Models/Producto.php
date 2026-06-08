<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen' 
    ];

    public function categoria(): BelongsTo 
    {
        return $this->belongsTo(Categoria::class);
    }

    // --- QUERY SCOPES MEJORADOS ---
    public function scopeBuscar($query, $termino) 
    {
        // Solo busca si hay texto
        if (!empty($termino)) {
            // El closure (function) encierra el "orWhere" para no romper los demás filtros
            return $query->where(function($q) use ($termino) {
                $q->where('nombre', 'LIKE', "%{$termino}%")
                  ->orWhere('descripcion', 'LIKE', "%{$termino}%");
            });
        }
        return $query;
    }

    public function scopeDeCategoria($query, $categoriaId) 
    {
        return $query->when(!empty($categoriaId), fn($q) => $q->where('categoria_id', $categoriaId));
    }

    public function scopeRangoPrecio($query, $min, $max) 
    {
        // Usamos is_numeric para no ignorar el filtro si escribes exactamente "0"
        return $query
            ->when(is_numeric($min), fn($q) => $q->where('precio', '>=', $min))
            ->when(is_numeric($max), fn($q) => $q->where('precio', '<=', $max));
    }
}