<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name']));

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

foreach (array_filter((['name']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
$paths = [
    'bag' => 'M6 8h12l1 12H5L6 8zM9 8V7a3 3 0 0 1 6 0v1',
    'search' => 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-4-4',
    'pin' => 'M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.800 7 11 7 11zM12 7.500a2.500 2.500 0 1 0 0 5 2.500 2.500 0 0 0 0-5z',
    'clock' => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3 2',
    'truck' => 'M3 6h11v10H3zM14 9h4l3 4v3h-7zM7 16a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM17 16a2 2 0 1 0 0 4 2 2 0 0 0 0-4z',
    'phone' => 'M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A15 15 0 0 1 4 5a1 1 0 0 1 1-1z',
    'plus' => 'M12 5v14M5 12h14',
    'menu' => 'M4 7h16M4 12h16M4 17h16',
    'down' => 'M6 9l6 6 6-6',
    'user' => 'M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4 20c0-3.500 3.500-6 8-6s8 2.500 8 6',
    'image' => 'M4 5h16v14H4zM4 16l5-5 4 4 2-2 5 5M15 8.500h.01',
    'star' => 'M12 4l2.500 5 5.500.800-4 3.900.900 5.500L12 16.600 7.100 19.200 8 13.700 4 9.800 9.500 9z',
    'megaphone' => 'M4 10v4l3 .5V20h3v-5l9 3V6L7 9.500 4 10z',
];
?>
<svg <?php echo e($attributes->merge(['class' => 'h-5 w-5 shrink-0'])); ?> viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo e($paths[$name]); ?>"/></svg>
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/components/icon.blade.php ENDPATH**/ ?>