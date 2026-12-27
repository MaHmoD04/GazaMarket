import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// العد التنازلي للمزادات. الوقت يصل بصيغة ISO مع المنطقة الزمنية
const two = (n) => String(n).padStart(2, '0');
function tick() {
    document.querySelectorAll('[data-countdown]').forEach((el) => {
        const left = Math.floor((new Date(el.dataset.countdown) - Date.now()) / 1000);
        if (left <= 0) {
            el.textContent = 'انتهى المزاد';
            return;
        }
        const days = Math.floor(left / 86400);
        const clock = [Math.floor((left % 86400) / 3600), Math.floor((left % 3600) / 60), left % 60].map(two).join(':');
        el.textContent = days ? `${days} يوم و ${clock}` : clock;
    });
}
if (document.querySelector('[data-countdown]')) {
    tick();
    setInterval(tick, 1000);
}

// تأكيد قبل الحذف والإلغاء، ومنع الإرسال مرتين
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
        return;
    }
    if (form.method === 'post') {
        setTimeout(() => form.querySelectorAll('button:not([type=button])').forEach((b) => (b.disabled = true)));
    }
});
window.addEventListener('pageshow', (event) => {
    if (event.persisted) document.querySelectorAll('button[disabled]').forEach((b) => (b.disabled = false));
});
