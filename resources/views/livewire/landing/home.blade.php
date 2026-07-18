<main
    class="min-h-screen overflow-x-hidden bg-white"
    x-data="{
        scrolled: false,
        init() {
            this.scrolled = window.scrollY > 20;
            window.addEventListener('scroll', () => { this.scrolled = window.scrollY > 20 }, { passive: true });
        },
    }"
>
    <x-landing.navbar />
    <x-landing.hero />
    <x-landing.clients :clients="$clients" />
    <x-landing.about />
    <x-landing.values :values="$values" />
    <x-landing.categories :categories="$categories" />
    <x-landing.products :products="$products" />
    <x-landing.services :services="$services" />
    <x-landing.stats :stats="$stats" />
    <x-landing.process />
    <x-landing.projects :projects="$projects" />
    <x-landing.testimonials :testimonials="$testimonials" />
    <x-landing.faq :faqs="$faqs" />
    <x-landing.contact />
    <x-landing.map />
    <x-landing.footer />
    <x-landing.whatsapp-button />
</main>
