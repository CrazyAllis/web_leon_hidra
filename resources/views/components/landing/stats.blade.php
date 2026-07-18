@props(['stats'])

<section class="bg-white py-20">
    <div class="mx-auto grid max-w-7xl gap-4 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
        @foreach ($stats as $stat)
            <div class="reveal rounded-lg border border-gray-200 p-7 text-center shadow-sm" data-counter data-target="{{ $stat['value'] }}">
                <p class="font-heading text-5xl font-bold text-[#111827]"><span data-counter-value>0</span>{{ $stat['suffix'] }}</p>
                <p class="mt-3 text-sm font-semibold uppercase tracking-[0.16em] text-gray-500">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>
