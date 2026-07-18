<header
    x-data="{ open: false }"
    :class="scrolled ? 'bg-[#111827]/95 shadow-2xl shadow-black/20 backdrop-blur-xl' : 'bg-transparent'"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
>
    <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="#inicio" class="group flex items-center gap-3" aria-label="Inicio">
            <span class="grid size-11 place-items-center rounded-lg bg-[#D4AF37] font-heading text-xl font-bold text-[#111827] shadow-lg shadow-[#D4AF37]/20">LH</span>
            <span class="leading-tight text-white">
                <span class="block font-heading text-lg font-bold uppercase tracking-normal">Leon Hidra</span>
                <span class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-white/70">Inversiones</span>
            </span>
        </a>

        <div class="hidden items-center gap-8 lg:flex">
            @foreach ([['Inicio', '#inicio'], ['Nosotros', '#nosotros'], ['Productos', '#productos'], ['Servicios', '#servicios'], ['Proyectos', '#proyectos'], ['Contacto', '#contacto']] as [$label, $href])
                <a href="{{ $href }}" class="text-sm font-semibold text-white/85 transition hover:text-[#FACC15]">{{ $label }}</a>
            @endforeach
        </div>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="#contacto" class="rounded-md bg-[#FACC15] px-5 py-3 text-sm font-bold text-[#111827] shadow-lg shadow-yellow-400/20 transition hover:-translate-y-0.5 hover:bg-white">Cotizar</a>
        </div>

        <button type="button" class="inline-flex size-11 items-center justify-center rounded-md border border-white/20 text-white lg:hidden" @click="open = !open" aria-label="Abrir menu">
            <span class="sr-only">Menu</span>
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    <div x-cloak x-show="open" x-transition.origin.top class="border-t border-white/10 bg-[#111827]/98 px-4 py-5 shadow-2xl lg:hidden">
        <div class="mx-auto grid max-w-7xl gap-2">
            @foreach ([['Inicio', '#inicio'], ['Nosotros', '#nosotros'], ['Productos', '#productos'], ['Servicios', '#servicios'], ['Proyectos', '#proyectos'], ['Contacto', '#contacto']] as [$label, $href])
                <a href="{{ $href }}" @click="open = false" class="rounded-md px-4 py-3 text-sm font-semibold text-white/90 transition hover:bg-white/10">{{ $label }}</a>
            @endforeach
            <a href="#contacto" @click="open = false" class="mt-2 rounded-md bg-[#FACC15] px-4 py-3 text-center text-sm font-bold text-[#111827]">Cotizar</a>
        </div>
    </div>
</header>
