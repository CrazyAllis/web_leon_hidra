@props(['products'])

<section class="bg-[#F8FAFC] py-24 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-heading eyebrow="Destacados" title="Productos de alta rotacion" copy="Seleccion pensada para consultas frecuentes en proyectos residenciales, comerciales e institucionales." />
        <div class="mt-14 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($products as $product)
                <article class="reveal overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                    <img class="h-56 w-full object-cover" src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy">
                    <div class="p-6">
                        <h3 class="font-heading text-2xl font-bold uppercase text-[#111827]">{{ $product['name'] }}</h3>
                        <p class="mt-3 min-h-20 text-sm leading-7 text-gray-600">{{ $product['copy'] }}</p>
                        <a href="#contacto" class="mt-5 inline-flex w-full justify-center rounded-md bg-[#111827] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#D4AF37] hover:text-[#111827]">Cotizar por WhatsApp</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
