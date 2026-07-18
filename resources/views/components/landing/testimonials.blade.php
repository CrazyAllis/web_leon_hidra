@props(['testimonials'])

<section class="bg-[#111827] py-24 text-white sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-heading tone="dark" eyebrow="Testimonios" title="Experiencias de atencion" copy="Comentarios tipo que reflejan las prioridades del servicio: claridad, coordinacion y cumplimiento." />
        <div class="mt-14 overflow-hidden" x-data="{ index: 0, total: {{ count($testimonials) }} }" x-init="setInterval(() => index = (index + 1) % total, 4500)">
            <div class="flex transition-transform duration-700" :style="`transform: translateX(-${index * 100}%);`">
                @foreach ($testimonials as $testimonial)
                    <article class="min-w-full px-1">
                        <div class="mx-auto max-w-3xl rounded-lg border border-white/10 bg-white/[0.05] p-8 text-center shadow-2xl">
                            <img class="mx-auto size-20 rounded-full object-cover ring-4 ring-[#D4AF37]/40" src="{{ $testimonial['photo'] }}" alt="{{ $testimonial['name'] }}" loading="lazy">
                            <p class="mt-8 text-xl leading-9 text-white/82">"{{ $testimonial['comment'] }}"</p>
                            <h3 class="mt-7 font-heading text-2xl font-bold uppercase">{{ $testimonial['name'] }}</h3>
                            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[#FACC15]">{{ $testimonial['company'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-6 flex justify-center gap-2">
                @foreach ($testimonials as $index => $testimonial)
                    <button type="button" class="size-2.5 rounded-full transition" :class="index === {{ $index }} ? 'bg-[#FACC15]' : 'bg-white/25'" @click="index = {{ $index }}" aria-label="Ver testimonio {{ $index + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>
