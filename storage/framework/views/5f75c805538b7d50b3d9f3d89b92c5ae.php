<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default', 'id' => null]));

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

foreach (array_filter((['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default', 'id' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $id ??= $bag.'_'.$name;
    $failed = $errors->getBag($bag);
    $secret = in_array($type, ['password', 'file'], true);
?>
<div>
    <label for="<?php echo e($id); ?>" class="label"><?php echo e($label); ?></label>
    <?php if($type === 'password'): ?>
        <div class="relative" x-data="{ show: false }">
            <input id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" type="password" :type="show ? 'text' : 'password'" dir="ltr" <?php echo e($attributes->merge(['class' => 'input pl-16 text-right'])); ?>>
            <button type="button" @click="show = !show" x-text="show ? 'إخفاء' : 'إظهار'" class="absolute inset-y-0 left-0 px-3 text-sm font-bold text-brand">إظهار</button>
        </div>
    <?php else: ?>
        <input id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" type="<?php echo e($type); ?>" <?php if (! ($secret)): ?> value="<?php echo e($failed->any() || ! $errors->any() ? old($name, $value) : $value); ?>" <?php endif; ?> <?php echo e($attributes->merge(['class' => 'input'])); ?>>
    <?php endif; ?>
    <?php if($hint): ?><p class="hint"><?php echo e($hint); ?></p><?php endif; ?>
    <?php $__currentLoopData = $failed->get($name); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p class="error"><?php echo e($message); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/components/field.blade.php ENDPATH**/ ?>