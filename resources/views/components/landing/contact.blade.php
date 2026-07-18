<section id="contacto" class="bg-white py-24 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:px-8">
        <div class="reveal">
            <x-landing.section-heading align="left" eyebrow="Contacto" title="Conversemos sobre tu requerimiento" copy="Envia tu lista de materiales, cantidades aproximadas y lugar de entrega para preparar una cotizacion ordenada." />
            <div class="mt-8 space-y-4 text-sm leading-7 text-gray-600">
                <p><strong class="text-[#111827]">Atencion:</strong> compras corporativas, ferreterias, contratistas y clientes finales.</p>
                <p><strong class="text-[#111827]">Canales:</strong> WhatsApp, correo y formulario web.</p>
                <p><strong class="text-[#111827]">Cobertura:</strong> coordinacion segun disponibilidad y zona de despacho.</p>
            </div>
        </div>

        <form class="reveal grid gap-5 rounded-lg border border-gray-200 bg-[#F8FAFC] p-6 shadow-xl sm:grid-cols-2">
            <label class="grid gap-2 text-sm font-semibold text-[#111827]">
                Nombre
                <input class="rounded-md border border-gray-200 bg-white px-4 py-3 outline-none transition focus:border-[#D4AF37] focus:ring-4 focus:ring-[#D4AF37]/15" type="text" name="name" autocomplete="name" placeholder="Tu nombre">
            </label>
            <label class="grid gap-2 text-sm font-semibold text-[#111827]">
                Correo
                <input class="rounded-md border border-gray-200 bg-white px-4 py-3 outline-none transition focus:border-[#D4AF37] focus:ring-4 focus:ring-[#D4AF37]/15" type="email" name="email" autocomplete="email" placeholder="correo@empresa.com">
            </label>
            <label class="grid gap-2 text-sm font-semibold text-[#111827]">
                Telefono
                <input class="rounded-md border border-gray-200 bg-white px-4 py-3 outline-none transition focus:border-[#D4AF37] focus:ring-4 focus:ring-[#D4AF37]/15" type="tel" name="phone" autocomplete="tel" placeholder="+51">
            </label>
            <label class="grid gap-2 text-sm font-semibold text-[#111827]">
                Empresa
                <input class="rounded-md border border-gray-200 bg-white px-4 py-3 outline-none transition focus:border-[#D4AF37] focus:ring-4 focus:ring-[#D4AF37]/15" type="text" name="company" autocomplete="organization" placeholder="Empresa o proyecto">
            </label>
            <label class="grid gap-2 text-sm font-semibold text-[#111827] sm:col-span-2">
                Mensaje
                <textarea class="min-h-36 rounded-md border border-gray-200 bg-white px-4 py-3 outline-none transition focus:border-[#D4AF37] focus:ring-4 focus:ring-[#D4AF37]/15" name="message" placeholder="Indica materiales, cantidades y distrito de entrega"></textarea>
            </label>
            <button type="button" class="rounded-md bg-[#111827] px-6 py-4 text-sm font-bold uppercase tracking-normal text-white transition hover:-translate-y-1 hover:bg-[#D4AF37] hover:text-[#111827] sm:col-span-2">Enviar solicitud</button>
        </form>
    </div>
</section>
