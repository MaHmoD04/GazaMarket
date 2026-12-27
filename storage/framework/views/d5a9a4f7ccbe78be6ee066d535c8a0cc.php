<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'المنتجات'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
        <?php if (isset($component)) { $__componentOriginal8b54caccbdedc8030792c13949386bbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8b54caccbdedc8030792c13949386bbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-title','data' => ['title' => 'المنتجات','text' => 'عدد النتائج: '.$products->total()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'المنتجات','text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('عدد النتائج: '.$products->total())]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8b54caccbdedc8030792c13949386bbd)): ?>
<?php $attributes = $__attributesOriginal8b54caccbdedc8030792c13949386bbd; ?>
<?php unset($__attributesOriginal8b54caccbdedc8030792c13949386bbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8b54caccbdedc8030792c13949386bbd)): ?>
<?php $component = $__componentOriginal8b54caccbdedc8030792c13949386bbd; ?>
<?php unset($__componentOriginal8b54caccbdedc8030792c13949386bbd); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginalcea9a310d2619ccd47b3237550ffcdb1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcea9a310d2619ccd47b3237550ffcdb1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ads','data' => ['placement' => 'products_top']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ads'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['placement' => 'products_top']); ?>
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

        <?php
            $current = request('category_id', request('category'));
            // الضغط على فئة يُبقي البحث وباقي التصفية كما هي
            $filters = array_filter(request()->only(['city', 'sale_type', 'sort', 'condition', 'min_price', 'max_price']) + ['q' => request('q', request('search'))]);
            $chips = $categories->flatMap(fn ($cat) => [$cat, ...$cat->children])->pluck('name_ar', 'id')->prepend('كل الفئات', '');
        ?>
        <nav aria-label="الفئات" class="mb-4 flex flex-wrap gap-2">
            <?php $__currentLoopData = $chips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('products.index', $filters + ($id ? ['category_id' => $id] : []))); ?>" class="<?php echo e((string) $id === (string) $current ? 'btn-primary' : 'btn'); ?>" <?php if((string) $id === (string) $current): ?> aria-current="true" <?php endif; ?>><?php echo e($name); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <form method="GET" action="<?php echo e(route('products.index')); ?>" class="card-pad mb-6 grid grid-cols-2 gap-3 lg:grid-cols-6">
            <input type="search" name="q" value="<?php echo e(request('q', request('search'))); ?>" placeholder="اسم المنتج" aria-label="بحث" class="input col-span-2">
            <?php if($current): ?><input type="hidden" name="category_id" value="<?php echo e($current); ?>"><?php endif; ?>
            <select name="city" aria-label="المدينة" class="input">
                <option value="">كل المدن</option>
                <?php $__currentLoopData = \App\Support\Cities::ALL; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(request('city') === $key): echo 'selected'; endif; ?>><?php echo e($city); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="sale_type" aria-label="نوع البيع" class="input">
                <option value="">ثابت ومزاد</option>
                <option value="fixed" <?php if(request('sale_type') === 'fixed'): echo 'selected'; endif; ?>>سعر ثابت</option>
                <option value="auction" <?php if(request('sale_type') === 'auction'): echo 'selected'; endif; ?>>مزاد</option>
            </select>
            <select name="sort" aria-label="الترتيب" class="input col-span-2 lg:col-span-1">
                <option value="latest">الأحدث</option>
                <option value="price_asc" <?php if(request('sort') === 'price_asc'): echo 'selected'; endif; ?>>الأقل سعرًا</option>
                <option value="price_desc" <?php if(request('sort') === 'price_desc'): echo 'selected'; endif; ?>>الأعلى سعرًا</option>
                <option value="popular" <?php if(request('sort') === 'popular'): echo 'selected'; endif; ?>>الأكثر مشاهدة</option>
            </select>
            <div class="col-span-2 flex gap-2 lg:col-span-1"><button class="btn-primary flex-1">بحث</button><a href="<?php echo e(route('products.index')); ?>" class="btn">مسح</a></div>
        </form>

        <?php if($products->isEmpty()): ?>
            <div class="empty">لا توجد منتجات مطابقة. جرّب كلمة أخرى أو امسح التصفية.</div>
        <?php else: ?>
            <div class="grid-cards"><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        <?php endif; ?>
        <?php echo e($products->links()); ?>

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
<?php /**PATH C:\Users\TOP\Downloads\souq-gaza\souq-gaza\resources\views/products/index.blade.php ENDPATH**/ ?>