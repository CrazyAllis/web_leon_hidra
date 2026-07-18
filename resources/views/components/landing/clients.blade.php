@props(['clients'])

<section id="clientes" class="bg-[#111827] py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-center text-sm font-semibold uppercase tracking-[0.24em] text-white/45">Empresas y profesionales que confian</p>
        <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($clients as $client)
                <div class="reveal grid min-h-24 place-items-center rounded-lg border border-white/10 bg-white/[0.04] px-4 text-center font-heading text-lg font-semibold uppercase text-white/80 transition hover:-translate-y-1 hover:border-[#D4AF37]/60 hover:text-[#FACC15]">
                    {{ $client }}
                </div>
            @endforeach
        </div>
    </div>
</section>
