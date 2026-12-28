<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['checked' => []]));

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

foreach (array_filter((['checked' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<fieldset>
    <legend class="label">الصلاحيات</legend>
    <div class="grid gap-2 sm:grid-cols-2">
        <?php $__currentLoopData = \App\Support\Permissions::ALL; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="check-row"><input type="checkbox" name="permissions[]" value="<?php echo e($key); ?>" class="check" <?php if(in_array($key, $checked, true)): echo 'checked'; endif; ?>><?php echo e($label); ?></label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</fieldset>
<?php /**PATH C:\Users\TOP\Downloads\gazamarket-update\resources\views/components/permission-checks.blade.php ENDPATH**/ ?>