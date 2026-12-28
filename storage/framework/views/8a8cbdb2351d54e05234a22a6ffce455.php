<?php
    $status = ['profile-updated' => 'تم حفظ بياناتك.', 'password-updated' => 'تم تغيير كلمة السر.'][session('status')] ?? null;
    $toasts = array_filter([
        'success' => session('success') ?? $status,
        'error' => session('error') ?? ($errors->any() ? $errors->first() : null),
    ]);
?>
<div class="toasts">
    <?php $__currentLoopData = $toasts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="toast toast-<?php echo e($type); ?>" role="<?php echo e($type === 'error' ? 'alert' : 'status'); ?>">
            <span class="toast-mark" aria-hidden="true"><?php echo e($type === 'error' ? '!' : '✓'); ?></span>
            <p><?php echo e($message); ?></p>
            <button type="button" data-dismiss class="toast-x" aria-label="إغلاق">×</button>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<style>
.toasts{position:fixed;top:1rem;left:50%;transform:translateX(-50%);width:min(26rem,calc(100% - 2rem));z-index:100;display:grid;gap:.5rem}
.toast{display:flex;align-items:center;gap:.75rem;background:#fff;color:#18231C;border:1px solid #DDE2DB;border-right:5px solid #0F4C2E;border-radius:12px;padding:1rem;font-weight:700;box-shadow:0 12px 30px #0003;animation:pop .25s ease-out}
.toast p{flex:1;margin:0}.toast-error{border-right-color:#dc2626}
.toast-mark{display:grid;place-items:center;width:28px;height:28px;border-radius:50%;background:#0F4C2E;color:#fff;flex:none}
.toast-error .toast-mark{background:#dc2626}.toast-x{font-size:1.3rem;line-height:1;cursor:pointer}
.confirm{margin:auto;width:min(26rem,calc(100% - 2rem));border:0;border-radius:14px;padding:1.5rem;font-weight:700;box-shadow:0 20px 50px #0005}
.confirm::backdrop{background:#18231c99}.confirm form{display:flex;justify-content:flex-end;gap:.5rem;margin-top:1.25rem}
.confirm button{padding:.55rem 1.1rem;border:1px solid #DDE2DB;border-radius:8px;background:#fff;font-weight:700;cursor:pointer}
.confirm button[value=yes]{background:#0F4C2E;border-color:#0F4C2E;color:#fff}
@keyframes pop{from{opacity:0;transform:translateY(-10px)}}
@media(prefers-reduced-motion:reduce){.toast{animation:none}}
</style>
<script>
document.querySelectorAll('.toast').forEach((t) => {
    t.querySelector('[data-dismiss]').onclick = () => t.remove();
    if (t.classList.contains('toast-success')) setTimeout(() => t.remove(), 6000);
});
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.dataset.confirm || form.dataset.confirmed) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    const box = document.createElement('dialog');
    box.className = 'confirm';
    box.innerHTML = '<p></p><form method="dialog"><button value="no">تراجع</button><button value="yes">تأكيد</button></form>';
    box.querySelector('p').textContent = form.dataset.confirm;
    box.onclose = () => {
        box.remove();
        if (box.returnValue !== 'yes') return;
        form.dataset.confirmed = '1';
        form.requestSubmit();
    };
    document.body.append(box);
    box.showModal();
});
</script>
<script>
(() => {
    let ctx;
    const muted = () => { try { return localStorage.getItem('mute') === '1'; } catch { return false; } };
    const audio = () => ctx ??= new AudioContext();
    const tone = () => {
        [880, 1175].forEach((hz, i) => {
            const osc = audio().createOscillator(), gain = audio().createGain(), at = audio().currentTime + i * 0.13;
            osc.frequency.value = hz;
            gain.gain.setValueAtTime(0.12, at);
            gain.gain.exponentialRampToValueAtTime(0.001, at + 0.18);
            osc.connect(gain).connect(audio().destination);
            osc.start(at);
            osc.stop(at + 0.2);
        });
    };
    // المتصفح قد يمنع الصوت قبل أول نقرة في الصفحة
    const beep = () => {
        if (muted()) return;
        audio().resume();
        setTimeout(() => audio().state === 'running' && tone(), 100);
    };
    document.addEventListener('pointerdown', () => audio().resume(), { once: true });
    if (document.querySelector('.toast')) beep();

    const toggle = document.querySelector('[data-mute]');
    if (toggle) {
        const label = () => toggle.textContent = muted() ? 'تشغيل صوت التنبيه' : 'كتم صوت التنبيه';
        toggle.onclick = () => { try { localStorage.setItem('mute', muted() ? '0' : '1'); } catch {} label(); beep(); };
        label();
    }
    <?php if(auth()->guard()->check()): ?>
    let known = <?php echo e(auth()->user()->unreadNotifications()->count()); ?>;
    setInterval(async () => {
        if (document.hidden) return;
        try {
            const res = await fetch(<?php echo \Illuminate\Support\Js::from(route('notifications.poll', [], false))->toHtml() ?>, { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const { count, message } = await res.json();
            if (count > known) {
                const t = document.createElement('div');
                t.className = 'toast';
                t.setAttribute('role', 'status');
                t.innerHTML = '<span class="toast-mark">🔔</span><p></p><button type="button" class="toast-x" aria-label="إغلاق">×</button>';
                t.querySelector('p').textContent = message;
                t.querySelector('button').onclick = () => t.remove();
                document.querySelector('.toasts').append(t);
                setTimeout(() => t.remove(), 8000);
                beep();
            }
            known = count;
            const bell = document.querySelector('[aria-label="الإشعارات"]');
            let badge = bell?.querySelector('.count');
            if (bell && count) {
                if (!badge) { badge = document.createElement('span'); badge.className = 'count'; bell.append(badge); }
                badge.textContent = count;
            }
        } catch {}
    }, 15000);
    <?php endif; ?>
})();
</script>
<?php /**PATH C:\Users\TOP\Downloads\gazamarket-update\resources\views/components/flash.blade.php ENDPATH**/ ?>