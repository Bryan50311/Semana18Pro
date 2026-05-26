<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Lapicero de Gel',
            'description' => 'Lapicero de tinta gel de color negro, trazo fino 0.5mm.',
            'price' => 1.50,
            'stock' => 100,
        ]);

        Product::create([
            'name' => 'Cuaderno Universitario',
            'description' => 'Cuaderno cuadriculado de 100 hojas con espiral metálico.',
            'price' => 3.80,
            'stock' => 50,
        ]);

        Product::create([
            'name' => 'Mochila Escolar Ergonómica',
            'description' => 'Mochila acolchada con múltiples compartimentos y protección lumbar.',
            'price' => 25.00,
            'stock' => 15,
        ]);

        Product::create([
            'name' => 'Calculadora Científica',
            'description' => 'Calculadora con 240 funciones científicas y pantalla de 2 líneas.',
            'price' => 18.50,
            'stock' => 20,
        ]);

        Product::create([
            'name' => 'Regla de Acrílico 30cm',
            'description' => 'Regla transparente y resistente con medidas en centímetros y pulgadas.',
            'price' => 0.80,
            'stock' => 40,
        ]);
    }
}
