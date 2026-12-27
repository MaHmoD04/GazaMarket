<?php if($paginator->hasPages()): ?>
    <nav aria-label="الصفحات" class="mt-8 flex items-center justify-center gap-4">
        <?php if(! $paginator->onFirstPage()): ?><a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" class="btn">السابق</a><?php endif; ?>
        <span class="text-sm text-muted">صفحة <?php echo e($paginator->currentPage()); ?> من <?php echo e($paginator->lastPage()); ?></span>
        <?php if($paginator->hasMorePages()): ?><a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" class="btn">التالي</a><?php endif; ?>
    </nav>
<?php endif; ?>
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/components/pagination.blade.php ENDPATH**/ ?>