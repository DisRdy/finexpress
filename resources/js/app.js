import Alpine from 'alpinejs';
import './auto-capitalize';
import './shipment-history-autocomplete';
import './shipment-weight-calculator';
import './receipt-qr';
import './receipt-generator';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Scroll Reveal (runs once per element)
    const revealElements = document.querySelectorAll('.reveal');
    if (prefersReducedMotion) {
        revealElements.forEach((el) => el.classList.add('is-visible'));
    } else if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );

        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('is-visible'));
    }

    // Animated Counter (runs once when entering viewport)
    const counters = document.querySelectorAll('.counter[data-target]');
    const animateCounter = (el) => {
        const target = parseInt(el.dataset.target, 10);
        const suffix = el.dataset.suffix || '';
        if (Number.isNaN(target)) {
            return;
        }

        if (prefersReducedMotion) {
            el.textContent = `${target.toLocaleString('id-ID')}${suffix}`;
            return;
        }

        const duration = 1400;
        const startTime = performance.now();

        const step = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(eased * target);
            el.textContent = `${current.toLocaleString('id-ID')}${suffix}`;

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = `${target.toLocaleString('id-ID')}${suffix}`;
            }
        };

        requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.3 }
        );

        counters.forEach((el) => counterObserver.observe(el));
    } else {
        counters.forEach((el) => animateCounter(el));
    }

    // Quick Tracking Box -> scroll & prefill main tracking input
    const quickForm = document.getElementById('quick-tracking-form');
    const quickInput = document.getElementById('quick-tracking-input');
    const mainInput = document.getElementById('tracking-number');

    if (quickForm && quickInput && mainInput) {
        quickForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const value = quickInput.value.trim();
            const trackingSection = document.getElementById('tracking');
            if (trackingSection) {
                trackingSection.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            }
            if (value) {
                mainInput.value = value;
            }
            setTimeout(() => mainInput.focus(), 350);
        });
    }
});
