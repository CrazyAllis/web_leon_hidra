<footer class="bg-[#111827] py-14 text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:grid-cols-3 lg:px-8">
        <div>
            <div class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-lg bg-[#D4AF37] font-heading text-xl font-bold text-[#111827]">LH</span>
                <div>
                    <p class="font-heading text-xl font-bold uppercase">Leon Hidra</p>
                    <p class="text-xs uppercase tracking-[0.18em] text-white/50">Inversiones</p>
                </div>
            </div>
            <p class="mt-5 text-sm leading-7 text-white/60">Materiales de construccion con atencion profesional para clientes B2B y B2C en Peru.</p>
        </div>
        <div>
            <h3 class="font-heading text-lg font-bold uppercase text-[#FACC15]">Enlaces</h3>
            <div class="mt-5 grid gap-3 text-sm text-white/68">
                <a href="#nosotros" class="hover:text-[#FACC15]">Nosotros</a>
                <a href="#productos" class="hover:text-[#FACC15]">Productos</a>
                <a href="#servicios" class="hover:text-[#FACC15]">Servicios</a>
                <a href="#contacto" class="hover:text-[#FACC15]">Contacto</a>
            </div>
        </div>
        <div>
            <h3 class="font-heading text-lg font-bold uppercase text-[#FACC15]">Redes</h3>
            <div class="mt-5 flex flex-wrap gap-3">
                @foreach (['WhatsApp', 'Facebook', 'Instagram', 'LinkedIn'] as $social)
                    <a href="#contacto" class="rounded-md border border-white/10 px-4 py-2 text-sm text-white/70 transition hover:border-[#D4AF37] hover:text-[#FACC15]">{{ $social }}</a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="mx-auto mt-10 max-w-7xl border-t border-white/10 px-4 pt-6 text-sm text-white/45 sm:px-6 lg:px-8">
        © {{ date('Y') }} INVERSIONES LEON HIDRA E.I.R.L. Todos los derechos reservados.
    </div>
</footer>
