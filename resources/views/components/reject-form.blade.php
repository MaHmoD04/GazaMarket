@props(['action'])
<div x-data="{ open: false }" class="contents">
    <button type="button" class="btn-danger" @click="open = !open" :aria-expanded="open">رفض</button>
    <form x-show="open" x-cloak method="POST" action="{{ $action }}" class="flex w-full flex-wrap gap-2">
        @csrf
        <input name="rejection_reason" required maxlength="500" placeholder="اكتب سبب الرفض ليصل إلى صاحب الطلب" aria-label="سبب الرفض" class="input min-w-0 flex-1">
        <button class="btn-danger">تأكيد الرفض</button>
    </form>
</div>
