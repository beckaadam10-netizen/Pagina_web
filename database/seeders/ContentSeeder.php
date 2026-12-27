<?php

namespace Database\Seeders;

use App\Enums\PublicationStatus;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->pages();
        $this->product();
        $this->services();
        Cache::forget('settings');
    }

    private function settings(): void
    {
        $values = [
            'company_name' => ['METALINE.DEV', 'general'],
            'company_tagline' => ['Desarrollo y administración de sistemas.', 'general'],
            'contact_email' => [config('sitio.contacto.correo'), 'contact'],
            'contact_phone' => [config('sitio.contacto.telefono'), 'contact'],
            // Mientras sea 0, el correo y el teléfono no aparecen en la web.
            'contact_visible' => ['0', 'contact'],
        ];

        foreach ($values as $key => [$value, $group]) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }
    }

    private function pages(): void
    {
        Page::firstOrCreate(['slug' => 'inicio'], [
            'title' => 'Creamos el sistema que tu empresa necesita',
            'intro' => 'Inventario, ventas, citas, personal o lo que uses cada día: lo desarrollamos a tu medida. Y si buscas algo listo, tienes nuestros productos por suscripción.',
            // Ejemplos de sistemas a medida que se muestran en la portada y en Productos.
            'sections' => [
                ['title' => 'Inventario y almacén', 'text' => 'Qué tienes, qué entra, qué sale y qué hay que reponer.', 'scene' => 'inventario', 'color' => 'coral'],
                ['title' => 'Citas y reservas', 'text' => 'Una agenda clara para tu equipo y tus clientes.', 'scene' => 'citas', 'color' => 'turquesa'],
                ['title' => 'Ventas y caja', 'text' => 'Registra cada venta y mira cómo va el negocio.', 'scene' => 'ventas', 'color' => 'violeta'],
                ['title' => 'Personal y tareas', 'text' => 'Quién hace qué, y en qué va cada tarea.', 'scene' => 'personal', 'color' => 'ambar'],
                ['title' => 'Rutas y entregas', 'text' => 'Sigue cada pedido hasta que llega.', 'scene' => 'rutas', 'color' => 'rubi'],
                ['title' => 'Atención al cliente', 'text' => 'Consultas y respuestas en un solo lugar.', 'scene' => 'atencion', 'color' => 'turquesa'],
            ],
            'status' => PublicationStatus::Published,
            'seo_title' => 'Sistemas a medida para empresas',
            'seo_description' => 'Desarrollamos y administramos sistemas empresariales, por suscripción o hechos a medida, con hosting, soporte y mantenimiento.',
        ]);

        Page::firstOrCreate(['slug' => 'nosotros'], [
            'title' => 'Quien lo desarrolla también lo administra',
            'intro' => 'METALINE.DEV desarrolla y administra sistemas para empresas. Creamos productos propios y soluciones a medida, y seguimos a cargo de ellos después de entregarlos.',
            'sections' => [
                ['title' => 'Qué hacemos', 'text' => 'Desarrollamos sistemas de gestión y aplicaciones web para empresas. Unos son productos nuestros, que se usan por suscripción. Otros los construimos para un solo cliente, según su forma de trabajar.'],
                ['title' => 'Qué nos distingue', 'text' => 'No entregamos un sistema y desaparecemos. El mismo equipo que lo programa se ocupa del hosting, los respaldos, la seguridad y el soporte, así que siempre sabes a quién acudir.'],
                ['title' => 'Cómo trabajamos', 'text' => 'Primero entendemos qué necesita tu empresa y después elegimos la tecnología. Si uno de nuestros productos ya lo resuelve, te lo mostramos. Si no, te proponemos uno a medida.'],
                ['title' => 'Nuestro compromiso', 'text' => 'Mantener cada sistema actualizado, protegido y con respaldo, para que puedas confiar en él todos los días.'],
            ],
            'status' => PublicationStatus::Published,
            'seo_title' => 'Nosotros',
            'seo_description' => 'METALINE.DEV desarrolla y administra sistemas para empresas: productos propios por suscripción y soluciones a medida.',
        ]);
    }

    private function product(): void
    {
        $category = Category::firstOrCreate(['type' => 'product', 'slug' => 'gestion-empresarial'], ['name' => 'Gestión empresarial']);

        $product = Product::withTrashed()->firstOrCreate(['slug' => 'metaline-legal'], [
            'category_id' => $category->id,
            'name' => 'Metaline Legal',
            'summary' => 'Procesos, clientes, gastos y cobros en un solo sistema.',
            'description' => 'Sistema para la gestión y seguimiento de procesos, clientes, gastos y cobros.',
            'problem_title' => 'El proceso y su dinero, en el mismo lugar',
            'problem' => 'Cuando los procesos están en un sitio y los pagos en otro, seguirlos cuesta más. Metaline Legal los reúne.',
            'status' => PublicationStatus::Published,
            'is_featured' => true,
            'seo_description' => 'Sistema para la gestión y seguimiento de procesos, clientes, gastos y cobros, por suscripción.',
        ]);

        if (! $product->wasRecentlyCreated) {
            return;
        }

        foreach ([
            ['Procesos', 'Gestiónalos y sigue su avance.'],
            ['Clientes', 'Gestiónalos desde el mismo sistema.'],
            ['Gastos', 'Registra lo que se va gastando.'],
            ['Cobros', 'Haz seguimiento de lo que se cobra.'],
        ] as $i => [$name, $description]) {
            $product->features()->create(['name' => $name, 'description' => $description, 'position' => $i]);
        }

        foreach ([
            ['¿Cómo se contrata?', 'Por suscripción. Hay distintos planes según las funciones que necesites.'],
            ['¿Tengo que contratar un hosting aparte?', 'No. Nosotros administramos la instalación, el hosting y las actualizaciones.'],
            ['¿Puedo verlo antes de contratar?', 'Sí. Solicita una demostración y te mostramos cómo funciona.'],
        ] as $i => [$question, $answer]) {
            $product->faqs()->create(['question' => $question, 'answer' => $answer, 'position' => $i]);
        }
    }

    private function services(): void
    {
        // Cada categoría es una capa del diagrama de servicios.
        $layers = [
            'Tu sistema' => [
                ['Desarrollo de sistemas a medida', 'Analizamos cómo trabaja tu empresa y construimos la aplicación web que necesita.', ['Se adapta a tu forma de trabajar', 'Automatiza tareas que hoy haces a mano']],
                ['Mantenimiento de sistemas', 'Corregimos, actualizamos y ajustamos tu sistema después de la entrega.', ['El sistema sigue al día', 'Los cambios los hace quien lo conoce']],
                ['Soporte técnico', 'Atendemos las dudas y los problemas de quienes usan el sistema.', ['Tu equipo sabe a quién acudir', 'Las dudas no detienen el trabajo']],
            ],
            'Base de datos' => [
                ['Administración de bases de datos', 'Cuidamos el orden, el rendimiento y el acceso a tu información.', ['Información ordenada', 'Acceso solo para quien corresponde']],
            ],
            'Servidor y nube' => [
                ['Hosting administrado', 'Alojamos tu sistema y gestionamos su dominio, sin que tengas que encargarte de la parte técnica.', ['Hosting y dominio en las mismas manos', 'Sin tareas técnicas para tu equipo']],
                ['Infraestructura cloud', 'Preparamos en la nube los recursos que tu sistema necesita.', ['Recursos según el uso real', 'Puede crecer con tu empresa']],
                ['Administración de servidores', 'Configuramos, actualizamos y mantenemos tus servidores.', ['Servidores actualizados', 'Menos tareas técnicas para tu equipo']],
            ],
            'Protección y respaldo' => [
                ['Respaldos y recuperación', 'Guardamos copias de tu información para poder recuperarla si algo falla.', ['Copias de tu información', 'Un plan para recuperarla']],
                ['Seguridad y monitoreo', 'Vigilamos el funcionamiento del sistema y protegemos sus accesos.', ['Accesos protegidos', 'Seguimiento del funcionamiento']],
            ],
        ];

        $position = 0;
        foreach (array_keys($layers) as $i => $name) {
            $category = Category::firstOrCreate(['type' => 'service', 'slug' => Str::slug($name)], ['name' => $name, 'position' => $i]);
            foreach ($layers[$name] as [$title, $description, $benefits]) {
                Service::withTrashed()->firstOrCreate(['slug' => Str::slug($title)], [
                    'category_id' => $category->id,
                    'title' => $title,
                    'description' => $description,
                    'benefits' => $benefits,
                    'status' => PublicationStatus::Published,
                    'position' => $position++,
                ]);
            }
        }
    }
}
