<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Lapicero de Gel',
            'descripcion' => 'Lapicero de tinta gel de color negro, trazo fino 0.5mm.',
            'precio' => 1.50,
            'stock' => 100,
        ]);

        Producto::create([
            'nombre' => 'Cuaderno Universitario',
            'descripcion' => 'Cuaderno cuadriculado de 100 hojas con espiral metálico.',
            'precio' => 3.80,
            'stock' => 50,
        ]);

        Producto::create([
            'nombre' => 'Mochila Escolar Ergonómica',
            'descripcion' => 'Mochila acolchada con múltiples compartimentos y protección lumbar.',
            'precio' => 25.00,
            'stock' => 15,
        ]);

        Producto::create([
            'nombre' => 'Calculadora Científica',
            'descripcion' => 'Calculadora con 240 funciones científicas y pantalla de 2 líneas.',
            'precio' => 18.50,
            'stock' => 20,
        ]);

        Producto::create([
            'nombre' => 'Regla de Acrílico 30cm',
            'descripcion' => 'Regla transparente y resistente con medidas en centímetros y pulgadas.',
            'precio' => 0.80,
            'stock' => 40,
        ]);
    }
}
