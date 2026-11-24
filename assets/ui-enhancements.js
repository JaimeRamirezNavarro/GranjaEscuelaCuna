// Entradas por sección: cada parte aparece al entrar en pantalla.
// Sin JS (o con movimiento reducido) el contenido se queda visible.
document.addEventListener('DOMContentLoaded', () => {
    if (!('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const nodes = Array.from(document.querySelectorAll(
        'section h2, section h3, section p, section figure, section .campo-fact, section .campo-faq, section .campo-link, ' +
        '.reveal-scope h2, .reveal-scope h3, .reveal-scope h4, .reveal-scope p, .reveal-scope figure, .reveal-scope img, .reveal-scope li, .reveal-scope button, .reveal-scope .campo-fact'
    )).filter((el) => !el.closest('.gallery-preview'));

    if (!nodes.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.05, rootMargin: '0px 0px -32px' });

    nodes.forEach((el, index) => {
        el.classList.add('ui-reveal');
        el.style.transitionDelay = `${(index % 3) * 70}ms`;
        observer.observe(el);
    });

    // Red de seguridad: nada puede quedarse oculto si el observer no dispara.
    window.setTimeout(() => {
        nodes.forEach((el) => el.classList.add('is-visible'));
    }, 3000);
});
