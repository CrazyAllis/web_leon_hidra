@props(['values'])

<section class="bg-[#F8FAFC] py-24 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-heading eyebrow="Valores" title="Principios que sostienen cada entrega" copy="La confianza no se improvisa: se construye con calidad, cumplimiento y una cultura de servicio consistente." />
        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($values as $value)
                <article class="reveal rounded-lg border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-[#D4AF37]/60 hover:shadow-xl">
                    <div class="grid size-12 place-items-center rounded-lg bg-[#111827] text-[#FACC15]">
                        <x-landing.icon :name="$value['icon']" class="size-6" />
                    </div>
                    <h3 class="mt-6 font-heading text-2xl font-bold uppercase text-[#111827]">{{ $value['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-gray-600">{{ $value['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
