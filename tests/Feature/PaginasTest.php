<?php

namespace Tests\Feature;

use App\Enums\PublicationStatus;
use App\Models\Page;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PaginasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['sitio.contacto' => ['correo' => 'ventas@ejemplo.test', 'telefono' => '70000000']]);
        $this->seed(DatabaseSeeder::class);
        $this->withoutVite();
    }

    #[DataProvider('paginas')]
    public function test_cada_pagina_responde(string $url, string $texto): void
    {
        $this->get($url)->assertOk()->assertSee($texto)->assertSee('<html lang="es">', false)->assertSee('rel="canonical"', false);
    }

    public static function paginas(): array
    {
        return [
            ['/', 'Sistemas que ordenan el trabajo de tu empresa'],
            ['/nosotros', 'Quien lo desarrolla también lo administra'],
            ['/productos', 'Metaline Legal'],
            ['/productos/metaline-legal', 'gestión y seguimiento de procesos, clientes, gastos y cobros'],
            ['/servicios', 'Respaldos y recuperación'],
            ['/planes', 'Metaline Legal'],
            ['/contacto', 'Enviar consulta'],
            ['/solicitar-demostracion?producto=metaline-legal', 'selected'],
            ['/solicitar-cotizacion?servicio=hosting-administrado', 'Hosting administrado'],
        ];
    }

    public function test_solo_se_ve_lo_publicado(): void
    {
        Product::query()->update(['status' => PublicationStatus::Draft]);
        Service::query()->update(['status' => PublicationStatus::Draft]);

        $this->get('/productos/metaline-legal')->assertNotFound()->assertSee('Esta página no existe');
        $this->get('/direccion-inexistente')->assertNotFound()->assertSee('Esta página no existe');
        $this->get('/productos')->assertOk()->assertDontSee('Ver detalles');
        $this->get('/')->assertOk()->assertDontSee('Hosting administrado');
        $this->get('/servicios')->assertOk();
        $this->get('/solicitar-demostracion')->assertOk();
    }

    public function test_los_planes_muestran_precio_o_consultar(): void
    {
        $product = Product::firstOrFail();
        $plan = $product->plans()->create(['name' => 'Plan de prueba', 'monthly_price' => 1250.5, 'currency' => 'BOB', 'max_users' => 5, 'is_active' => true, 'limits' => ['Almacenamiento' => '1 GB']]);
        $plan->features()->attach($product->features()->first());
        $product->plans()->create(['name' => 'Plan oculto', 'is_active' => false]);

        foreach (['/planes', '/productos/metaline-legal'] as $url) {
            $this->get($url)->assertOk()->assertSee('1.250,50 BOB')->assertSee('Consultar')->assertSee('Hasta 5')
                ->assertSee('Incluido')->assertSee('1 GB')->assertDontSee('Plan oculto');
        }
    }

    public function test_el_contacto_permanece_oculto_hasta_activarlo(): void
    {
        $this->get('/contacto')->assertDontSee('ventas@ejemplo.test')->assertDontSee('70000000');

        Setting::where('key', 'contact_visible')->firstOrFail()->update(['value' => '1']);

        $this->get('/contacto')->assertSee('ventas@ejemplo.test')->assertSee('tel:70000000');
    }

    public function test_sembrar_otra_vez_no_duplica_ni_pisa_cambios(): void
    {
        Page::where('slug', 'inicio')->firstOrFail()->update(['title' => 'Título editado']);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame('Título editado', Page::where('slug', 'inicio')->value('title'));
        $this->assertSame([1, 4, 3, 9, 3], [Product::count(), Product::first()->features()->count(), Product::first()->faqs()->count(), Service::count(), Role::count()]);
    }

    public function test_sitemap_y_robots(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')->assertSee('/productos/metaline-legal');
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    public function test_no_hay_registro_publico_de_usuarios(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }
}
