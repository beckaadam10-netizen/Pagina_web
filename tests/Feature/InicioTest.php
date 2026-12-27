<?php

namespace Tests\Feature;

use Tests\TestCase;

class InicioTest extends TestCase
{
    public function test_la_portada_responde_en_espanol(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertSee('METALINE.DEV')
            ->assertSee('<html lang="es">', false);
    }

    public function test_no_hay_registro_publico_de_usuarios(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }
}
