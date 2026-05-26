<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VentaApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verificar que se puede obtener la lista de productos.
     */
    public function test_se_puede_listar_productos(): void
    {
        Producto::create([
            'nombre' => 'Producto de Prueba',
            'descripcion' => 'Descripción de Prueba',
            'precio' => 10.00,
            'stock' => 50,
        ]);

        $respuesta = $this->getJson('/api/productos');

        $respuesta->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment([
                     'nombre' => 'Producto de Prueba',
                     'stock' => 50,
                 ]);
    }

    /**
     * Verificar que se puede registrar una venta y se descuenta el stock correctamente.
     */
    public function test_se_puede_registrar_venta_y_reducir_stock(): void
    {
        $producto = Producto::create([
            'nombre' => 'Producto de Prueba',
            'descripcion' => 'Descripción de Prueba',
            'precio' => 10.00,
            'stock' => 50,
        ]);

        $respuesta = $this->postJson('/api/ventas', [
            'producto_id' => $producto->id,
            'cantidad' => 10,
        ]);

        $respuesta->assertStatus(201)
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('data.venta.cantidad', 10)
                 ->assertJsonPath('data.venta.total', 100);

        // Verificar que el stock se redujo en la tabla productos
        $this->assertEquals(40, $producto->fresh()->stock);

        // Verificar que la venta se registró en la tabla ventas
        $this->assertDatabaseHas('ventas', [
            'producto_id' => $producto->id,
            'cantidad' => 10,
            'total' => 100.00,
        ]);
    }

    /**
     * Verificar que no se puede registrar una venta con stock insuficiente.
     */
    public function test_no_se_puede_registrar_venta_con_stock_insuficiente(): void
    {
        $producto = Producto::create([
            'nombre' => 'Producto de Prueba',
            'descripcion' => 'Descripción de Prueba',
            'precio' => 10.00,
            'stock' => 5,
        ]);

        $respuesta = $this->postJson('/api/ventas', [
            'producto_id' => $producto->id,
            'cantidad' => 10,
        ]);

        $respuesta->assertStatus(400)
                 ->assertJsonPath('success', false)
                 ->assertJsonPath('message', "Stock insuficiente para el producto 'Producto de Prueba'. Stock actual: 5.");

        // Verificar que el stock no cambió
        $this->assertEquals(5, $producto->fresh()->stock);

        // Verificar que no se registró ninguna venta
        $this->assertDatabaseCount('ventas', 0);
    }
}
