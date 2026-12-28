<?php if (isset($component)) { $__componentOriginaldc6c47b2dbde2c874161740878d1c990 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc6c47b2dbde2c874161740878d1c990 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin','data' => ['title' => 'المستخدمون','text' => 'العدد: '.$users->total()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'المستخدمون','text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('العدد: '.$users->total())]); ?>
    <form class="mb-4 flex gap-2">
        <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="الاسم أو البريد أو اسم المستخدم" aria-label="بحث" class="input flex-1">
        <button class="btn-primary">بحث</button>
    </form>
    <div class="card overflow-x-auto">
        <table class="w-full text-right text-sm">
            <thead><tr class="bg-brand-soft"><th class="p-3">الاسم</th><th class="p-3">البريد الإلكتروني</th><th class="p-3">النوع</th><th class="p-3">تاريخ التسجيل</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t border-line">
                        <td class="p-3"><b><?php echo e($user->name); ?></b><br><bdi class="text-muted"><?php echo e($user->username); ?></bdi></td>
                        <td class="p-3" dir="ltr"><?php echo e($user->email ?: '—'); ?></td>
                        <td class="p-3"><?php echo e($user->isDelivery() ? 'ديليفري' : 'مستخدم'); ?><?php if($user->google_id): ?> (Google) <?php endif; ?></td>
                        <td class="p-3"><?php echo e($user->created_at?->format('d/m/Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="p-4 text-muted">لا توجد نتائج.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($users->links()); ?></div>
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
<?php /**PATH C:\Users\TOP\Downloads\gazamarket-update\resources\views/admin/users.blade.php ENDPATH**/ ?>