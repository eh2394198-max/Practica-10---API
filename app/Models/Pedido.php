<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'items', 'total'];

    protected function casts(): array
    {
        return [
            'items' => 'array', // Transforma el JSON a Array automáticamente
        ];
    }
}