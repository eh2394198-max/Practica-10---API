<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Laptop Gamer',
            'descripcion' => 'Laptop de alto rendimiento',
            'precio' => 1500.50,
            'stock' => 10
        ]);

        Producto::create([
            'nombre' => 'Mouse Inalámbrico',
            'descripcion' => 'Mouse ergonómico',
            'precio' => 25.99,
            'stock' => 50
        ]);
    }
}