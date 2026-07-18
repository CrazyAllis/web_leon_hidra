<section class="bg-[#F8FAFC] py-24 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-heading eyebrow="Como trabajamos" title="Un proceso claro de principio a fin" copy="Menos friccion para comprar, confirmar y recibir materiales segun la necesidad de cada proyecto." />
        <div class="mt-14 grid gap-5 md:grid-cols-4">
            @foreach ([['01', 'Contacto'], ['02', 'Cotizacion'], ['03', 'Confirmacion'], ['04', 'Despacho']] as [$number, $label])
                <div class="reveal relative rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                    <span class="font-heading text-5xl font-bold text-[#D4AF37]">{{ $number }}</span>
                    <h3 class="mt-8 font-heading text-2xl font-bold uppercase text-[#111827]">{{ $label }}</h3>
                    <p class="mt-3 text-sm leading-7 text-gray-600">Coordinamos cada etapa con informacion precisa y seguimiento comercial.</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
