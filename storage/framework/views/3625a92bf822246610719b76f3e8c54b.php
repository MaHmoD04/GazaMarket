<?php $__currentLoopData = ['success' => 'border-brand-line bg-brand-soft text-brand', 'error' => 'border-red-200 bg-red-50 text-red-800']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $style): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(session($key)): ?>
        <div role="status" class="mb-5 rounded-xl border px-4 py-3 font-bold <?php echo e($style); ?>"><?php echo e(session($key)); ?></div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/components/flash.blade.php ENDPATH**/ ?>