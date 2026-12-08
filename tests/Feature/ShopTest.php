<?php

namespace Tests\Feature;

use Tests\TestCase;

class ShopTest extends TestCase
{
    public function test_store_pages_render_without_database_or_session_storage(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-product-grid', false)
            ->assertSee('images/ice-cubes-water.jpg');

        $this->get('/productos')
            ->assertOk()
            ->assertSee('data-product-grid', false);

        $this->get('/nosotros')
            ->assertOk()
            ->assertSee('SOBRE FREEZY');

        $this->get('/contacto')
            ->assertOk()
            ->assertSee('PEDIDOS Y CONSULTAS');

        $this->get('/pedido')
            ->assertOk()
            ->assertSee('Datos del pedido')
            ->assertSee('no envía ni guarda pedidos en un servidor');
    }

    public function test_database_backed_api_is_not_registered(): void
    {
        $this->getJson('/api/products')->assertNotFound();
        $this->postJson('/api/orders')->assertNotFound();
    }
}
