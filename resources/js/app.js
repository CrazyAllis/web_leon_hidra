const revealElements = () => {
    const elements = document.querySelectorAll('.reveal');

    if (!('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.16 });

    elements.forEach((element) => observer.observe(element));
};

const animateCounters = () => {
    const counters = document.querySelectorAll('[data-counter]');

    if (!('IntersectionObserver' in window)) {
        counters.forEach((counter) => {
            counter.querySelector('[data-counter-value]').textContent = counter.dataset.target;
        });
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const counter = entry.target;
            const target = Number(counter.dataset.target || 0);
            const valueElement = counter.querySelector('[data-counter-value]');
            const duration = 1400;
            const start = performance.now();

            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                valueElement.textContent = Math.round(target * eased).toLocaleString('es-PE');

                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            };

            requestAnimationFrame(tick);
            observer.unobserve(counter);
        });
    }, { threshold: 0.35 });

    counters.forEach((counter) => observer.observe(counter));
};

document.addEventListener('DOMContentLoaded', () => {
    revealElements();
    animateCounters();
});
