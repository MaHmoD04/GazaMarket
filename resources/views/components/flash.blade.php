@php
    $status = ['profile-updated' => 'تم حفظ بياناتك.', 'password-updated' => 'تم تغيير كلمة السر.'][session('status')] ?? null;
    $toasts = array_filter([
        'success' => session('success') ?? $status,
        'error' => session('error') ?? ($errors->any() ? $errors->first() : null),
    ]);
@endphp
<div class="toasts">
    @foreach ($toasts as $type => $message)
        <div class="toast toast-{{ $type }}" role="{{ $type === 'error' ? 'alert' : 'status' }}">
            <span class="toast-mark" aria-hidden="true">{{ $type === 'error' ? '!' : '✓' }}</span>
            <p>{{ $message }}</p>
            <button type="button" data-dismiss class="toast-x" aria-label="إغلاق">×</button>
        </div>
    @endforeach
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
