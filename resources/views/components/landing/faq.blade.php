@props(['faqs'])

<section class="bg-[#F8FAFC] py-24 sm:py-28">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <x-landing.section-heading eyebrow="FAQ" title="Preguntas frecuentes" copy="Respuestas rapidas para iniciar una cotizacion con informacion clara." />
        <div class="mt-12 space-y-4" x-data="{ active: 0 }">
            @foreach ($faqs as $index => $faq)
                <div class="reveal rounded-lg border border-gray-200 bg-white shadow-sm">
                    <button type="button" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left" @click="active = active === {{ $index }} ? null : {{ $index }}">
                        <span class="font-heading text-xl font-bold uppercase text-[#111827]">{{ $faq['question'] }}</span>
                        <span class="grid size-8 shrink-0 place-items-center rounded-md bg-[#111827] text-[#FACC15]">
                            <svg class="size-5 transition" :class="active === {{ $index }} ? 'rotate-45' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="1.8" d="M12 5v14m7-7H5" /></svg>
                        </span>
                    </button>
                    <div x-cloak x-show="active === {{ $index }}" x-transition class="px-6 pb-6 text-sm leading-7 text-gray-600">{{ $faq['answer'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
