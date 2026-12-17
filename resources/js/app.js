import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';
import Chart from 'chart.js/auto';

Alpine.plugin(persist);

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.start();

// Release transition guard cleanly after initial Alpine hydration frame
requestAnimationFrame(() => {
    requestAnimationFrame(() => {
        document.documentElement.classList.remove('asetra-preload');
    });
});

// Subtle top sapphire progress indicator for same-origin navigation
document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    const link = event.target.closest('a[href]');
    if (!link) return;

    const href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.hasAttribute('download')) {
        return;
    }

    if (link.target && link.target !== '_self') {
        return;
    }

    try {
        const targetUrl = new URL(link.href, window.location.origin);
        if (targetUrl.origin !== window.location.origin) {
            return;
        }
        if (targetUrl.href === window.location.href) {
            return;
        }
    } catch {
        return;
    }

    const bar = document.getElementById('asetra-nav-progress');
    if (bar) {
        bar.classList.add('is-loading');
    }
});

window.addEventListener('pageshow', () => {
    const bar = document.getElementById('asetra-nav-progress');
    if (bar) {
        bar.classList.remove('is-loading');
    }
});
