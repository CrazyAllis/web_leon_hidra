@props(['eyebrow', 'title', 'copy' => null, 'align' => 'center', 'tone' => 'light'])

<div @class([
    'mx-auto max-w-3xl reveal',
    'text-center' => $align === 'center',
    'text-left' => $align === 'left',
])>
    <p class="text-sm font-bold uppercase tracking-[0.22em] text-[#D4AF37]">{{ $eyebrow }}</p>
    <h2 @class([
        'mt-3 font-heading text-3xl font-bold uppercase leading-tight sm:text-4xl lg:text-5xl',
        'text-[#111827]' => $tone === 'light',
        'text-white' => $tone === 'dark',
    ])>{{ $title }}</h2>
    @if ($copy)
        <p @class([
            'mt-5 text-base leading-8 sm:text-lg',
            'text-gray-600' => $tone === 'light',
            'text-white/68' => $tone === 'dark',
        ])>{{ $copy }}</p>
    @endif
</div>
