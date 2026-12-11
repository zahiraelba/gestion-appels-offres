import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

// Reusable animated KPI counter directive/helper
window.animateCounter = function (el, target) {
    const end = parseInt(target, 10);
    if (isNaN(end) || end <= 0) {
        el.textContent = target;
        return;
    }
    const duration = 650;
    const startTime = performance.now();
    const step = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(eased * end).toLocaleString('fr-FR');
        if (progress < 1) {
            requestAnimationFrame(step);
        }
    };
    requestAnimationFrame(step);
};

// Reusable SaaS confirmation modal helper
window.confirmActionForm = function (formEl, title, message) {
    window.dispatchEvent(new CustomEvent('open-confirm-modal', {
        detail: { formEl, title, message }
    }));
};

Alpine.start();
