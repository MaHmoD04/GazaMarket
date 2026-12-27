<x-app-layout title="طلبات التوصيل">
    <div class="wrap max-w-5xl py-6 sm:py-8">
        <x-flash />
        <x-page-title title="طلبات التوصيل" text="الطلبات التي اختارك فيها المشترون." />

        @if ($provider->state() === 'pending')
            <div class="mb-6 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 font-bold text-amber-900">طلب انضمامك قيد المراجعة. ستظهر للمشترين بعد موافقة الإدارة.</div>
        @elseif ($provider->state() === 'rejected')
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800"><b>لم تتم الموافقة على طلبك.</b> السبب: {{ $provider->rejection_reason }}. عدّل بياناتك في الأسفل واحفظها ليعود الطلب إلى المراجعة.</div>
        @endif

        @if ($jobs->isEmpty())
            <div class="empty">لا توجد طلبات توصيل بعد.</div>
        @else
            <ul class="card rows">
                @foreach ($jobs as $job)
                    <li class="flex flex-wrap items-center justify-between gap-4 p-4">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2"><b class="break-words">{{ $job->product_title }}</b><span class="badge badge-{{ $job->status }}">{{ $job->status === 'pending' ? 'طلب جديد' : \App\Models\DeliveryRequest::STATUSES[$job->status] }}</span></div>
                            @if ($job->product)<p class="text-sm text-muted">الاستلام من: {{ \App\Support\Cities::name($job->product->city) }}، {{ $job->product->location }}@if($job->status === 'accepted' && $job->product->contact_phone)، البائع <a href="tel:{{ $job->product->contact_phone }}" dir="ltr" class="text-link">{{ $job->product->contact_phone }}</a>@endif</p>@endif
                            <p class="break-words text-sm text-muted">التسليم إلى: {{ $job->address }}</p>
                            @if ($job->note)<p class="break-words text-sm">ملاحظة: {{ $job->note }}</p>@endif
                            <p class="font-bold text-brand">{{ $job->price ? number_format($job->price, 0).' ₪' : 'السعر بالاتفاق' }}</p>
                            @if ($job->status === 'accepted')<p>المشتري: {{ $job->buyer->name }} <a href="tel:{{ $job->phone }}" dir="ltr" class="text-link">{{ $job->phone }}</a></p>@endif
                        </div>
                        <div class="flex gap-2">
                            @foreach (['pending' => ['accepted' => 'قبول', 'rejected' => 'اعتذار'], 'accepted' => ['delivered' => 'تم التسليم']][$job->status] ?? [] as $status => $label)
                                <form method="POST" action="{{ route('delivery.requests.answer', $job) }}">@csrf<input type="hidden" name="status" value="{{ $status }}"><button class="{{ $status === 'rejected' ? 'btn-danger' : 'btn-primary' }}">{{ $label }}</button></form>
                            @endforeach
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
        {{ $jobs->links() }}

        <form method="POST" action="{{ route('delivery.profile') }}" class="card-pad mt-8 grid gap-5 sm:grid-cols-2">
            @csrf @method('PUT')
            <h2 class="sm:col-span-2">بيانات العمل</h2>
            <x-provider-fields :provider="$provider" />
            <label class="check-row sm:col-span-2"><input type="checkbox" name="is_available" value="1" class="check" @checked($provider->is_available)>أنا متاح الآن لاستقبال طلبات جديدة</label>
            <button class="btn-primary sm:col-span-2">حفظ البيانات</button>
        </form>
    </div>
</x-app-layout>
