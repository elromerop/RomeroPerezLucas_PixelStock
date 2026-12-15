<?php

namespace Database\Factories;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producte>
 */
class ProducteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku'=>fake()->unique(),
            'nom'=>fake()->name(),
            'plataforma'=>fake()->randomElement(Plataforma::cases()),
            'preu_venda'=>fake()->randomFloat(2,10,70),
            'categoria_id'=>Categoria::inRandomOrder()->first()->id,
        ];
    }
}
