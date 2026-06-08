<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoriaFactory extends Factory
{
    public function definition(): array
    {
        $nombre = $this->faker->unique()->words(2, true);
        
        return [
            'nombre'      => ucfirst($nombre),
            'slug'        => Str::slug($nombre),
            'descripcion' => $this->faker->sentence(),
        ];
    }
}