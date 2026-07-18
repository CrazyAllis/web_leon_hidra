@props(['services'])

<section id="servicios" class="bg-[#111827] py-24 text-white sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
            <x-landing.section-heading tone="dark" align="left" eyebrow="Servicios" title="Gestion comercial pensada para avanzar" copy="Atendemos compras simples y requerimientos por proyecto con una experiencia clara, rapida y profesional." />
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ($services as $service)
                    <article class="reveal rounded-lg border border-white/10 bg-white/[0.04] p-6 transition hover:-translate-y-2 hover:border-[#D4AF37]/60 hover:bg-white/[0.07]">
                        <x-landing.icon :name="$service['icon']" class="size-9 text-[#FACC15]" />
                        <h3 class="mt-5 font-heading text-2xl font-bold uppercase">{{ $service['title'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-white/65">{{ $service['copy'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
