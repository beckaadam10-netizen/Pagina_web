{{-- Portada provisional: comprueba Blade, Tailwind y la tipografía. La definitiva se construye en la etapa 5. --}}
<x-web-layout>
    <main class="mx-auto flex min-h-screen max-w-7xl flex-col justify-center gap-6 px-6">
        <p class="text-xl font-bold">{{ config('app.name') }}</p>
        <h1 class="max-w-4xl text-5xl md:text-7xl">Sistemas que ordenan el trabajo de tu empresa</h1>
        <p class="max-w-xl text-lg text-gris">Estamos construyendo nuestra nueva web.</p>
        <div class="h-[3px] w-full bg-vino-claro"></div>
    </main>
</x-web-layout>
