<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Models\ContactInquiry;
use App\Models\DemoRequest;
use App\Models\Product;
use App\Models\QuoteRequest;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SolicitudesTest extends TestCase
{
    use RefreshDatabase;

    private const PERSONA = ['name' => 'Ana Prueba', 'company' => 'Empresa de prueba', 'email' => 'ana@ejemplo.com', 'phone' => '+591 70000000'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->withoutVite();
    }

    public function test_guarda_los_tres_tipos_sin_enviar_correos(): void
    {
        Mail::fake();
        $product = Product::firstOrFail();

        $this->from('/contacto')->post('/contacto', self::PERSONA + ['subject' => 'Consulta', 'message' => 'Hola'])->assertRedirect('/contacto')->assertSessionHas('enviado');
        $this->postJson('/solicitar-demostracion', self::PERSONA + ['product_id' => $product->id, 'availability' => 'Lunes'])->assertCreated()->assertJsonStructure(['message']);
        $this->postJson('/solicitar-cotizacion', self::PERSONA + ['system_type' => 'Inventario', 'description' => 'Control de stock'])->assertCreated();

        $this->assertSame(RequestStatus::New, ContactInquiry::sole()->status);
        $this->assertTrue(DemoRequest::sole()->product->is($product));
        $this->assertSame('Inventario', QuoteRequest::sole()->system_type);
        Mail::assertNothingOutgoing();
    }

    public function test_valida_en_el_servidor_y_en_espanol(): void
    {
        $this->postJson('/solicitar-cotizacion', ['email' => 'malo', 'phone' => 'abc'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name' => 'Completa este campo.', 'email' => 'Escribe un correo', 'phone' => 'Escribe un teléfono', 'description' => 'Completa']);
        $this->postJson('/solicitar-demostracion', self::PERSONA + ['product_id' => 9999])->assertJsonValidationErrors('product_id');
        $this->assertSame(0, QuoteRequest::count() + DemoRequest::count());
    }

    public function test_no_se_puede_fijar_el_estado_desde_fuera(): void
    {
        $this->postJson('/contacto', self::PERSONA + ['subject' => 'A', 'message' => 'B', 'status' => 'done'])->assertCreated();
        $this->assertSame(RequestStatus::New, ContactInquiry::sole()->status);
    }

    public function test_descarta_el_spam_y_limita_los_envios(): void
    {
        $datos = self::PERSONA + ['subject' => 'A', 'message' => 'B'];
        $this->postJson('/contacto', $datos + ['website' => 'http://spam.test'])->assertCreated();
        $this->assertSame(0, ContactInquiry::count());

        foreach (range(1, 4) as $i) {
            $this->postJson('/contacto', $datos)->assertCreated();
        }
        $this->postJson('/contacto', $datos)->assertTooManyRequests();
        $this->assertSame(4, ContactInquiry::count());
    }
}
