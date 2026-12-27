<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['placement']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['placement']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php $ads = \App\Models\Ad::shownIn($placement)->limit(6)->get(); ?>
<?php if($ads->isNotEmpty()): ?>
    <section aria-label="إعلانات" <?php echo e($attributes->merge(['class' => 'mb-8 flex snap-x gap-4 overflow-x-auto overflow-y-hidden pb-1'])); ?>>
        <?php $__currentLoopData = $ads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $tag = $ad->href() ? 'a' : 'div'; ?>
            <<?php echo e($tag); ?> <?php if($ad->href()): ?> href="<?php echo e($ad->href()); ?>" <?php if(str_starts_with($ad->href(), 'http')): ?> target="_blank" rel="noopener noreferrer sponsored" <?php endif; ?> <?php endif; ?>
                class="card relative w-[88%] shrink-0 snap-start overflow-hidden <?php echo e($ads->count() === 1 ? 'sm:w-full' : 'sm:w-[calc(50%-8px)]'); ?>">
                <img src="<?php echo e(asset('storage/'.$ad->image_path)); ?>" alt="" class="w-full object-cover <?php echo e($ads->count() === 1 ? 'aspect-[5/2] sm:aspect-[5/1]' : 'aspect-[5/2]'); ?>">
                <span class="badge absolute right-3 top-3 border border-line bg-white">إعلان</span>
                <p class="border-t border-line px-4 py-2.5 font-bold"><?php echo e($ad->title); ?></p>
            </<?php echo e($tag); ?>>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
<?php endif; ?>
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/components/ads.blade.php ENDPATH**/ ?>