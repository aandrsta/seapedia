<?php $__env->startSection('title', 'Riwayat Pesanan - SEAPEDIA'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-sand-50/50 py-10 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <?php if (isset($component)) { $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.back-button','data' => ['href' => route('products.index'),'label' => 'Ke Katalog Produk']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('products.index')),'label' => 'Ke Katalog Produk']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687)): ?>
<?php $attributes = $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687; ?>
<?php unset($__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687)): ?>
<?php $component = $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687; ?>
<?php unset($__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687); ?>
<?php endif; ?>
            <span class="text-xs font-bold text-sand-500 uppercase tracking-widest">AKUN PEMBELI</span>
        </div>

        <div class="mb-8">
            <h1 class="text-3xl font-black text-navy-900 tracking-tight">Riwayat Pesanan Saya</h1>
            <p class="text-xs text-sand-500 font-medium mt-1">Pantau status pesanan, riwayat belanja hasil laut, dan rincian transaksi Anda.</p>
        </div>

        <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>

        <!-- Status Filter Tabs -->
        <div class="bg-white rounded-2xl border border-sand-300 shadow-sm p-1.5 mb-8 flex items-center gap-1 overflow-x-auto scrollbar-none">
            <a href="<?php echo e(route('buyer.orders.index')); ?>" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 <?php echo e(!$status ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100'); ?>">
                <span>Semua Pesanan</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full <?php echo e(!$status ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800'); ?>"><?php echo e($counts['all']); ?></span>
            </a>
            
            <a href="<?php echo e(route('buyer.orders.index', ['status' => 'sedang_dikemas'])); ?>" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 <?php echo e($status === 'sedang_dikemas' ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100'); ?>">
                <span>Sedang Dikemas</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full <?php echo e($status === 'sedang_dikemas' ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800'); ?>"><?php echo e($counts['sedang_dikemas']); ?></span>
            </a>

            <a href="<?php echo e(route('buyer.orders.index', ['status' => 'menunggu_pengirim'])); ?>" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 <?php echo e($status === 'menunggu_pengirim' ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100'); ?>">
                <span>Menunggu Driver</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full <?php echo e($status === 'menunggu_pengirim' ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800'); ?>"><?php echo e($counts['menunggu_pengirim']); ?></span>
            </a>

            <a href="<?php echo e(route('buyer.orders.index', ['status' => 'sedang_dikirim'])); ?>" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 <?php echo e($status === 'sedang_dikirim' ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100'); ?>">
                <span>Sedang Dikirim</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full <?php echo e($status === 'sedang_dikirim' ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800'); ?>"><?php echo e($counts['sedang_dikirim']); ?></span>
            </a>

            <a href="<?php echo e(route('buyer.orders.index', ['status' => 'pesanan_selesai'])); ?>" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 <?php echo e($status === 'pesanan_selesai' ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100'); ?>">
                <span>Selesai</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full <?php echo e($status === 'pesanan_selesai' ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800'); ?>"><?php echo e($counts['pesanan_selesai']); ?></span>
            </a>
        </div>

        <?php if($orders->isEmpty()): ?>
            <!-- Empty State -->
            <div class="bg-white rounded-[24px] border border-sand-300 p-12 text-center shadow-warm max-w-lg mx-auto my-8">
                <div class="w-16 h-16 bg-sand-100 rounded-full flex items-center justify-center mx-auto mb-4 text-sand-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
                <h3 class="text-base font-black text-navy-900">Belum Ada Pesanan</h3>
                <p class="text-xs text-sand-500 font-medium mt-1 mb-6">Anda belum memiliki riwayat pesanan dengan status ini.</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-md rounded-xl text-xs font-bold px-5 inline-flex items-center gap-2">
                    Mulai Belanja Produk Laut
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $statusBadgeClass = match($order->status) {
                            'sedang_dikemas' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'menunggu_pengirim' => 'bg-sky-100 text-sky-800 border-sky-200',
                            'sedang_dikirim' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            'pesanan_selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'dikembalikan' => 'bg-coral-100 text-coral-800 border-coral-200',
                            default => 'bg-sand-100 text-sand-800 border-sand-200'
                        };
                        $statusLabel = match($order->status) {
                            'sedang_dikemas' => 'Sedang Dikemas',
                            'menunggu_pengirim' => 'Menunggu Driver',
                            'sedang_dikirim' => 'Sedang Dikirim Driver',
                            'pesanan_selesai' => 'Pesanan Selesai',
                            'dikembalikan' => 'Dikembalikan',
                            default => $order->status
                        };
                        $firstItem = $order->items->first();
                        $extraItemCount = $order->items->count() - 1;
                    ?>

                    <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-5 hover:border-sand-400 transition-all space-y-4">
                        
                        <!-- Order Card Header -->
                        <div class="flex items-center justify-between border-b border-sand-150 pb-3 gap-2 flex-wrap">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-black text-xs shrink-0">
                                    <?php echo e(strtoupper(substr($order->store->name ?? 'SEAPEDIA', 0, 2))); ?>

                                </span>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider"><?php echo e($order->store->name ?? 'Toko Seapedia'); ?></h3>
                                        <span class="text-[10px] text-sand-400 font-mono">#<?php echo e($order->order_number); ?></span>
                                    </div>
                                    <p class="text-[10px] text-sand-500 font-medium mt-0.5">
                                        Tanggal: <?php echo e($order->created_at->translatedFormat('d M Y, H:i')); ?>

                                    </p>
                                </div>
                            </div>

                            <span class="px-2.5 py-1 text-[10px] font-black rounded-full border uppercase tracking-wider <?php echo e($statusBadgeClass); ?>">
                                <?php echo e($statusLabel); ?>

                            </span>
                        </div>

                        <!-- Item Snippet -->
                        <?php if($firstItem): ?>
                            <div class="flex items-center gap-4 py-1">
                                <div class="w-14 h-14 rounded-xl border border-sand-200 overflow-hidden shrink-0 bg-sand-100">
                                    <?php if($firstItem->product && $firstItem->product->image_src): ?>
                                        <img src="<?php echo e($firstItem->product->image_src); ?>" alt="<?php echo e($firstItem->product_name); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center text-sand-400 font-bold text-[10px]">NO IMG</div>
                                    <?php endif; ?>
                                </div>

                                <div class="flex-grow min-w-0">
                                    <h4 class="text-xs font-bold text-navy-900 truncate"><?php echo e($firstItem->product_name); ?></h4>
                                    <p class="text-[11px] text-sand-500 font-medium mt-0.5">
                                        <?php echo e($firstItem->quantity); ?> barang x Rp <?php echo e(number_format($firstItem->product_price, 0, ',', '.')); ?>

                                    </p>
                                    <?php if($extraItemCount > 0): ?>
                                        <p class="text-[10px] font-bold text-teal-600 mt-1">
                                            + <?php echo e($extraItemCount); ?> produk lainnya
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Card Footer -->
                        <div class="pt-3 border-t border-sand-150 flex items-center justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-bold text-sand-400 uppercase tracking-widest block">Total Pesanan</span>
                                <span class="text-sm font-black text-teal-700">Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
                            </div>

                            <a href="<?php echo e(route('buyer.orders.show', $order->id)); ?>" class="btn btn-secondary btn-sm rounded-xl text-xs font-bold px-4">
                                Detail Pesanan
                            </a>
                        </div>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <!-- Pagination -->
                <div class="pt-4">
                    <?php echo e($orders->links()); ?>

                </div>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dini/Sites/seapedia/resources/views/buyer/orders/index.blade.php ENDPATH**/ ?>