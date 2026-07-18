@props(['projects'])

<section id="proyectos" class="bg-white py-24 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-heading eyebrow="Proyectos" title="Abastecimiento para diferentes frentes" copy="Referencias tipo de los escenarios donde una gestion de materiales confiable marca diferencia." />
        <div class="mt-14 grid gap-6 lg:grid-cols-3">
            @foreach ($projects as $project)
                <article class="reveal group relative min-h-[420px] overflow-hidden rounded-lg bg-[#111827]">
                    <img class="absolute inset-0 h-full w-full object-cover opacity-70 transition duration-500 group-hover:scale-110" src="{{ $project['image'] }}" alt="{{ $project['title'] }}" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#111827] via-[#111827]/35 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-7 text-white">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#FACC15]">{{ $project['location'] }}</p>
                        <h3 class="mt-3 font-heading text-3xl font-bold uppercase">{{ $project['title'] }}</h3>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
