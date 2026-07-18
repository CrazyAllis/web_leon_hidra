@props(['categories'])

<section id="productos" class="bg-white py-24 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-heading eyebrow="Categorias" title="Lineas para obra, comercio e industria" copy="Un portafolio preparado para compras de construccion, mantenimiento, seguridad y acabados." />
        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $category)
                <article class="reveal group relative min-h-72 overflow-hidden rounded-lg bg-[#111827] shadow-lg">
                    <img class="absolute inset-0 h-full w-full object-cover opacity-55 transition duration-500 group-hover:scale-110 group-hover:opacity-70" src="{{ $category['image'] }}" alt="{{ $category['name'] }}" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#111827] via-[#111827]/50 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                        <x-landing.icon :name="$category['icon']" class="size-9 text-[#FACC15]" />
                        <h3 class="mt-4 font-heading text-3xl font-bold uppercase">{{ $category['name'] }}</h3>
                        <p class="mt-2 text-sm text-white/72">Cotizacion y disponibilidad segun requerimiento.</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
