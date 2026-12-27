<?php
    $me = auth()->user();
    $mine = $product->user_id === $me->id;
    $auction = $product->isAuction() ? $product->auction : null;
?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => $product->title] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="wrap py-6 sm:py-8">
        <?php if (isset($component)) { $__componentOriginal5168fdb0c14fd91c6598264bc4be63f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.flash','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flash'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2)): ?>
<?php $attributes = $__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2; ?>
<?php unset($__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5168fdb0c14fd91c6598264bc4be63f2)): ?>
<?php $component = $__componentOriginal5168fdb0c14fd91c6598264bc4be63f2; ?>
<?php unset($__componentOriginal5168fdb0c14fd91c6598264bc4be63f2); ?>
<?php endif; ?>
        <?php if($errors->any()): ?><div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 font-bold text-red-800"><?php echo e($errors->first()); ?></div><?php endif; ?>

        <?php if (! ($product->isApproved())): ?>
            <div class="mb-5 flex flex-wrap items-center gap-3 rounded-xl border border-line bg-white px-4 py-3">
                <span class="badge badge-<?php echo e($product->status); ?>"><?php echo e(\App\Models\Product::STATUSES[$product->status] ?? $product->status); ?></span>
                <?php if($product->status === 'pending'): ?><span>المنتج غير معروض للناس حتى توافق عليه الإدارة.</span><?php endif; ?>
                <?php if($product->status === 'rejected' && $product->rejection_reason): ?><span>سبب الرفض: <?php echo e($product->rejection_reason); ?></span><?php endif; ?>
                <?php if($product->status !== 'sold' && $me->hasPermission('approve')): ?>
                    <form method="POST" action="<?php echo e(route('admin.products.approve', $product)); ?>"><?php echo csrf_field(); ?><button class="btn-primary">قبول المنتج</button></form>
                    <?php if($product->status === 'pending'): ?><?php if (isset($component)) { $__componentOriginal9c8c332f268bc2abcbe328bf569288c9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9c8c332f268bc2abcbe328bf569288c9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.reject-form','data' => ['action' => route('admin.products.reject', $product)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('reject-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.products.reject', $product))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9c8c332f268bc2abcbe328bf569288c9)): ?>
<?php $attributes = $__attributesOriginal9c8c332f268bc2abcbe328bf569288c9; ?>
<?php unset($__attributesOriginal9c8c332f268bc2abcbe328bf569288c9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9c8c332f268bc2abcbe328bf569288c9)): ?>
<?php $component = $__componentOriginal9c8c332f268bc2abcbe328bf569288c9; ?>
<?php unset($__componentOriginal9c8c332f268bc2abcbe328bf569288c9); ?>
<?php endif; ?><?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="grid items-start gap-6 lg:grid-cols-2">
            <div x-data="{ src: <?php echo \Illuminate\Support\Js::from($product->images->first()?->url)->toHtml() ?> }">
                <div class="card flex aspect-[4/3] items-center justify-center overflow-hidden bg-gray-50">
                    <?php if($product->images->isNotEmpty()): ?>
                        <img src="<?php echo e($product->images->first()->url); ?>" :src="src" alt="<?php echo e($product->title); ?>" class="h-full w-full object-contain">
                    <?php else: ?>
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'image','class' => 'h-14 w-14 text-brand']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'image','class' => 'h-14 w-14 text-brand']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php if($product->images->count() > 1): ?>
                    <div class="mt-3 flex gap-2 overflow-x-auto overflow-y-hidden p-1">
                        <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" @click="src = <?php echo \Illuminate\Support\Js::from($image->url)->toHtml() ?>" aria-label="الصورة <?php echo e($loop->iteration); ?>" class="thumb" :class="src === <?php echo \Illuminate\Support\Js::from($image->url)->toHtml() ?> && 'ring-2 ring-brand'"><img src="<?php echo e($image->url); ?>" alt="" class="h-full w-full object-cover"></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="space-y-5">
                <section class="card-pad">
                    <p class="text-sm font-bold text-brand"><?php echo e($product->category->name_ar ?? ''); ?></p>
                    <h1 class="mt-1 break-words"><?php echo e($product->title); ?></h1>
                    <p class="mt-3 text-3xl font-extrabold text-brand"><?php echo e(number_format($auction?->current_price ?? $product->price, 0)); ?> ₪ <?php if($auction): ?><span class="text-sm font-medium text-muted"><?php echo e($auction->hasEnded() ? 'السعر النهائي' : 'السعر الحالي'); ?></span><?php endif; ?></p>
                    <dl class="mt-5 grid grid-cols-[max-content_minmax(0,1fr)] gap-x-6 gap-y-2 border-t border-line pt-4">
                        <dt class="text-muted">الحالة</dt><dd class="font-medium"><?php echo e(\App\Models\Product::CONDITIONS[$product->condition] ?? $product->condition); ?></dd>
                        <dt class="text-muted">المكان</dt><dd class="break-words font-medium"><?php echo e(\App\Support\Cities::name($product->city)); ?>، <?php echo e($product->location); ?></dd>
                        <dt class="text-muted">البائع</dt><dd class="font-medium"><?php echo e($product->user->name); ?></dd>
                        <dt class="text-muted">المشاهدات</dt><dd class="font-medium"><?php echo e($product->views_count); ?></dd>
                    </dl>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <?php if($product->contact_phone && ! $mine): ?><a href="tel:<?php echo e($product->contact_phone); ?>" class="btn-primary flex-1"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'phone','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>اتصل بالبائع <span dir="ltr"><?php echo e($product->contact_phone); ?></span></a><?php endif; ?>
                        <?php if($product->canBeDeliveredTo($me)): ?><a href="<?php echo e(route('delivery.request', $product)); ?>" class="btn-accent flex-1"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'truck','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'truck','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>اطلب توصيل</a><?php endif; ?>
                        <?php if($mine || $me->hasPermission('delete')): ?>
                            <form method="POST" action="<?php echo e(route('products.destroy', $product)); ?>" data-confirm="حذف «<?php echo e($product->title); ?>» نهائيًا؟ لا يمكن التراجع." class="flex-1"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-danger w-full">حذف المنتج</button></form>
                        <?php endif; ?>
                    </div>
                </section>

                <?php if($auction): ?>
                    <section class="card-pad border-accent-line">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2>المزاد</h2>
                            <?php if($auction->isActive()): ?>
                                <span class="flex items-center gap-2 font-bold text-accent-dark"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clock','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span data-countdown="<?php echo e($auction->end_time->toIso8601String()); ?>" class="tabular-nums"><?php echo e($auction->timeRemaining()); ?></span></span>
                            <?php elseif($auction->hasEnded()): ?><span class="badge">انتهى المزاد</span>
                            <?php else: ?><span class="badge badge-pending">يبدأ بعد الموافقة</span><?php endif; ?>
                        </div>
                        <p class="mt-1 text-sm text-muted">أقل زيادة <?php echo e(number_format($auction->min_increment, 0)); ?> ₪ <?php if($auction->isActive()): ?>، ينتهي <?php echo e($auction->end_time->timezone('Asia/Gaza')->format('Y-m-d H:i')); ?><?php endif; ?></p>
                        <?php if($auction->winner_id === $me->id): ?><p class="mt-3 rounded-lg bg-brand-soft px-3 py-2 font-bold text-brand">مبروك، أنت الفائز. تواصل مع البائع لإتمام الشراء.</p><?php endif; ?>

                        <?php if($auction->isActive() && ! $mine): ?>
                            <form method="POST" action="<?php echo e(route('auctions.bid', $auction)); ?>" class="mt-4 flex gap-2">
                                <?php echo csrf_field(); ?>
                                <input type="number" name="amount" step="0.01" min="<?php echo e($auction->minimumBid()); ?>" value="<?php echo e($auction->minimumBid()); ?>" aria-label="مبلغ المزايدة" required class="input min-w-0">
                                <button class="btn-accent px-6">زايد</button>
                            </form>
                            <?php if($myBid): ?>
                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-lg bg-paper px-3 py-2">
                                    <span>مزايدتك: <b><?php echo e(number_format($myBid->amount, 0)); ?> ₪</b></span>
                                    <form method="POST" action="<?php echo e(route('auctions.withdraw', $auction)); ?>" data-confirm="إلغاء مزايدتك على هذا المنتج؟"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn-danger">إلغاء مزايدتي</button></form>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if($mine && $auction->isActive()): ?>
                            <form method="POST" action="<?php echo e(route('auctions.close-early', $auction)); ?>" data-confirm="إنهاء المزاد الآن؟" class="mt-4"><?php echo csrf_field(); ?><button class="btn-primary w-full"><?php echo e($auction->bids->isEmpty() ? 'إنهاء المزاد' : 'إنهاء المزاد وقبول أعلى مزايدة'); ?></button></form>
                        <?php endif; ?>

                        <?php if($auction->bids->isNotEmpty()): ?>
                            <h3 class="mt-5">أعلى المزايدات</h3>
                            <ol class="rows mt-1">
                                <?php $__currentLoopData = $auction->bids->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bid): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="flex justify-between gap-3 py-2"><span><?php echo e($bid->user->name); ?> <small class="text-muted"><?php echo e($bid->created_at->diffForHumans()); ?></small></span><b><?php echo e(number_format($bid->amount, 0)); ?> ₪</b></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

                <section class="card-pad"><h2>الوصف</h2><p class="mt-2 whitespace-pre-line break-words"><?php echo e($product->description); ?></p></section>

                <?php if($mine && $product->deliveryOffers->isNotEmpty()): ?>
                    <section class="card-pad">
                        <h2>عروض التوصيل</h2>
                        <div class="rows mt-2"><?php $__currentLoopData = $product->deliveryOffers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('delivery.offer-row', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                    </section>
                <?php endif; ?>

                <?php if($me->isDelivery() && $me->deliveryProvider?->is_verified && $product->isApproved()): ?>
                    <form method="POST" action="<?php echo e(route('delivery.offers.store', $product)); ?>" class="card-pad grid gap-4 sm:grid-cols-2">
                        <?php echo csrf_field(); ?>
                        <h2 class="sm:col-span-2">قدّم عرض توصيل للبائع</h2>
                        <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'price','label' => 'سعر التوصيل (₪)','type' => 'number','min' => '1','step' => '0.5','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'price','label' => 'سعر التوصيل (₪)','type' => 'number','min' => '1','step' => '0.5','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
                        <?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'estimated_days','label' => 'عدد الأيام','type' => 'number','min' => '1','max' => '30']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'estimated_days','label' => 'عدد الأيام','type' => 'number','min' => '1','max' => '30']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
                        <div class="sm:col-span-2"><?php if (isset($component)) { $__componentOriginalae4c123bc9806121d87d234de2f27a3b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae4c123bc9806121d87d234de2f27a3b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.field','data' => ['name' => 'notes','label' => 'ملاحظات','maxlength' => '500']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'notes','label' => 'ملاحظات','maxlength' => '500']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $attributes = $__attributesOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__attributesOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae4c123bc9806121d87d234de2f27a3b)): ?>
<?php $component = $__componentOriginalae4c123bc9806121d87d234de2f27a3b; ?>
<?php unset($__componentOriginalae4c123bc9806121d87d234de2f27a3b); ?>
<?php endif; ?></div>
                        <button class="btn-primary sm:col-span-2">إرسال العرض</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php if (isset($component)) { $__componentOriginalcea9a310d2619ccd47b3237550ffcdb1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcea9a310d2619ccd47b3237550ffcdb1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ads','data' => ['placement' => 'product_page','class' => 'mt-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ads'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['placement' => 'product_page','class' => 'mt-8']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcea9a310d2619ccd47b3237550ffcdb1)): ?>
<?php $attributes = $__attributesOriginalcea9a310d2619ccd47b3237550ffcdb1; ?>
<?php unset($__attributesOriginalcea9a310d2619ccd47b3237550ffcdb1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcea9a310d2619ccd47b3237550ffcdb1)): ?>
<?php $component = $__componentOriginalcea9a310d2619ccd47b3237550ffcdb1; ?>
<?php unset($__componentOriginalcea9a310d2619ccd47b3237550ffcdb1); ?>
<?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/products/show.blade.php ENDPATH**/ ?>