<?php $__env->startSection('title', 'Kategori Produk - SEAPEDIA'); ?>

<?php $__env->startSection('content'); ?>
<section class="bg-sand-100 py-16 min-h-[calc(100vh-16rem)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Component -->
        <?php if (isset($component)) { $__componentOriginalfd1f218809a441e923395fcbf03e4272 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd1f218809a441e923395fcbf03e4272 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.header','data' => ['title' => 'Katalog','highlight' => 'Kategori','description' => 'Jelajahi produk maritim kami berdasarkan kategori pilihan untuk mempermudah navigasi belanja Anda.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Katalog','highlight' => 'Kategori','description' => 'Jelajahi produk maritim kami berdasarkan kategori pilihan untuk mempermudah navigasi belanja Anda.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd1f218809a441e923395fcbf03e4272)): ?>
<?php $attributes = $__attributesOriginalfd1f218809a441e923395fcbf03e4272; ?>
<?php unset($__attributesOriginalfd1f218809a441e923395fcbf03e4272); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd1f218809a441e923395fcbf03e4272)): ?>
<?php $component = $__componentOriginalfd1f218809a441e923395fcbf03e4272; ?>
<?php unset($__componentOriginalfd1f218809a441e923395fcbf03e4272); ?>
<?php endif; ?>

        <!-- Uniform 3-Column Grid Layout (Large Category Cards) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 animate-cinematic delay-100">
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-span-1">
                    <a href="<?php echo e(route('products.index', ['search' => $category->name])); ?>" 
                       class="collection-card group bg-navy-900 relative block overflow-hidden rounded-[20px] h-[360px] shadow-warm-lg transition-all duration-300 border border-sand-300/40">
                        
                        <img src="<?php echo e(asset($category->image)); ?>" 
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" 
                             alt="<?php echo e($category->name); ?>" />
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/20 to-transparent transition-opacity duration-300 group-hover:from-navy-950/80 z-10"></div>

                        <!-- Content Container -->
                        <div class="collection-card-content text-left p-8">
                            <h3 class="text-2xl font-black text-white leading-none uppercase tracking-tight"><?php echo e($category->name); ?></h3>
                            
                            <!-- Hover-only Details -->
                            <p class="collection-card-description text-sm text-sand-300 font-medium leading-relaxed">
                                <?php echo e($category->description); ?>

                            </p>
                        </div>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full py-16 text-center">
                    <p class="text-sand-600 font-semibold text-sm">Tidak ada kategori yang tersedia saat ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dini/Sites/seapedia/resources/views/categories/index.blade.php ENDPATH**/ ?>