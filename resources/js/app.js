//js //utama
// entry point JavaScript aplikasi Jejak Alumni
import Alpine from 'alpinejs';
import { initAnimations } from './animations';
import { initCharts } from './charts';
import { initDataTables } from './datatables';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initAnimations();
    initCharts();
    initDataTables();

    // tampilkan state loading pada tombol submit form non-GET
    document.querySelectorAll('form').forEach((form) => {
        if ((form.getAttribute('method') || 'get').toLowerCase() === 'get' || form.hasAttribute('data-no-loading')) {
            return;
        }
        form.addEventListener('submit', () => {
            const buttons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
            buttons.forEach((btn) => {
                btn.disabled = true;
                const loadingText = btn.dataset.loadingText || 'Memproses...';
                if (btn.tagName === 'BUTTON') {
                    btn.textContent = loadingText;
                } else {
                    btn.value = loadingText;
                }
            });
        });
    });
});
