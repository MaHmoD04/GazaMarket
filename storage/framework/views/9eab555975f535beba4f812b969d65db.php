<?php if(config('services.google.client_id')): ?>
    <a href="<?php echo e(route('google.redirect')); ?>" class="btn mt-6 min-h-[50px] w-full">
        <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true"><path fill="#4285F4" d="M45 24.5c0-1.6-.1-3.1-.4-4.5H24v8.5h11.8c-.5 2.8-2.1 5.1-4.400 6.700v5.500h7.100C42.700 36.900 45 31.200 45 24.500z"/><path fill="#34A853" d="M24 46c5.900 0 10.900-2 14.500-5.300l-7.100-5.500c-2 1.300-4.500 2.100-7.400 2.100-5.700 0-10.600-3.900-12.300-9.100H4.300v5.700C7.900 41.100 15.400 46 24 46z"/><path fill="#FBBC05" d="M11.700 28.200a13.2 13.2 0 0 1 0-8.4v-5.700H4.3a22 22 0 0 0 0 19.800z"/><path fill="#EA4335" d="M24 10.700c3.200 0 6.100 1.100 8.400 3.300l6.300-6.300C34.900 4.100 29.900 2 24 2 15.4 2 7.900 6.900 4.300 14.100l7.4 5.700c1.700-5.200 6.6-9.100 12.300-9.100z"/></svg>
        المتابعة بحساب Google
    </a>
    <p class="my-4 flex items-center gap-3 text-sm text-muted before:h-px before:flex-1 before:bg-line after:h-px after:flex-1 after:bg-line">أو</p>
<?php endif; ?>
<?php /**PATH C:\Users\TOP\Downloads\gazamarket-update\resources\views/components/google-button.blade.php ENDPATH**/ ?>