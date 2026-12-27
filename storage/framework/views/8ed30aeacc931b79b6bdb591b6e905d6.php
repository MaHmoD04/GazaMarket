<?php
    $me = auth()->user();
    $cards = [
        ['منتجات بانتظار الموافقة', $stats['pending_products'], $me->hasPermission('approve') ? route('admin.products.pending') : null],
        ['منتجات معروضة', $stats['approved_products'], route('admin.products.index', ['status' => 'approved'])],
        ['مزادات مفتوحة', $stats['active_auctions'], route('auctions.index')],
        ['مستخدمون', $stats['users'], null],
        ['ديليفري معتمد', $stats['delivery_providers'], $me->hasPermission('delivery') ? route('admin.providers.index') : null],
        ['طلبات ديليفري جديدة', $stats['pending_providers'], $me->hasPermission('delivery') ? route('admin.providers.index') : null],
    ];
?>
<?php if (isset($component)) { $__componentOriginaldc6c47b2dbde2c874161740878d1c990 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc6c47b2dbde2c874161740878d1c990 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin','data' => ['title' => 'لوحة الأدمن','text' => $me->isOwner() ? 'أنت الأدمن الأساسي ولديك كل الصلاحيات.' : 'صلاحياتك: '.(\App\Support\Permissions::labels($me->permissions ?? []) ?: 'لا توجد')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'لوحة الأدمن','text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($me->isOwner() ? 'أنت الأدمن الأساسي ولديك كل الصلاحيات.' : 'صلاحياتك: '.(\App\Support\Permissions::labels($me->permissions ?? []) ?: 'لا توجد'))]); ?>
    <div class="mb-6 grid grid-cols-2 gap-3 xl:grid-cols-3">
        <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <<?php echo e($url ? 'a' : 'div'); ?> <?php if($url): ?> href="<?php echo e($url); ?>" <?php endif; ?> class="card p-4 <?php echo e($url ? 'hover:border-brand' : ''); ?>"><span class="block text-3xl font-extrabold text-brand"><?php echo e($value); ?></span><span class="text-sm text-muted"><?php echo e($label); ?></span></<?php echo e($url ? 'a' : 'div'); ?>>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="grid items-start gap-6 xl:grid-cols-2">
        <section class="card-pad">
            <h2>أحدث المنتجات المنتظرة</h2>
            <ul class="rows mt-2">
                <?php $__empty_1 = true; $__currentLoopData = $latestPending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="flex items-center justify-between gap-3 py-3"><div class="min-w-0"><a href="<?php echo e(route('products.show', $product)); ?>" class="text-link break-words"><?php echo e($product->title); ?></a><p class="text-sm text-muted"><?php echo e($product->user->name); ?>، <?php echo e($product->created_at->diffForHumans()); ?></p></div>
                        <?php if($me->hasPermission('approve')): ?><form method="POST" action="<?php echo e(route('admin.products.approve', $product)); ?>"><?php echo csrf_field(); ?><button class="btn-primary">قبول</button></form><?php endif; ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="py-3 text-muted">لا توجد منتجات تنتظر.</li><?php endif; ?>
            </ul>
        </section>
        <section class="card-pad">
            <h2>أحدث البلاغات</h2>
            <ul class="rows mt-2">
                <?php $__empty_1 = true; $__currentLoopData = $latestReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="py-3"><b><?php echo e($report->reason); ?></b><p class="text-sm text-muted">من <?php echo e($report->reporter->name ?? 'مستخدم'); ?></p></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="py-3 text-muted">لا توجد بلاغات جديدة.</li><?php endif; ?>
            </ul>
        </section>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldc6c47b2dbde2c874161740878d1c990)): ?>
<?php $attributes = $__attributesOriginaldc6c47b2dbde2c874161740878d1c990; ?>
<?php unset($__attributesOriginaldc6c47b2dbde2c874161740878d1c990); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldc6c47b2dbde2c874161740878d1c990)): ?>
<?php $component = $__componentOriginaldc6c47b2dbde2c874161740878d1c990; ?>
<?php unset($__componentOriginaldc6c47b2dbde2c874161740878d1c990); ?>
<?php endif; ?>
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>