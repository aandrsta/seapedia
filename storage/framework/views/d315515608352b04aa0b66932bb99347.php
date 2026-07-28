<?php $__env->startSection('title', 'Detail Pesanan #' . $order->order_number . ' - SEAPEDIA'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-sand-50/50 py-10 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <div class="mb-8 flex items-center justify-between">
            <?php if (isset($component)) { $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.back-button','data' => ['href' => route('buyer.orders.index'),'label' => 'Kembali ke Riwayat Pesanan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('buyer.orders.index')),'label' => 'Kembali ke Riwayat Pesanan']); ?>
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
            <span class="text-xs font-bold text-sand-500 uppercase tracking-widest font-mono">#<?php echo e($order->order_number); ?></span>
        </div>

        <div class="mb-8 flex items-center justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-2xl font-black text-navy-900 tracking-tight">Detail Pesanan</h1>
                <p class="text-xs text-sand-500 font-medium mt-1">Dibuat pada <?php echo e($order->created_at->translatedFormat('d F Y, H:i')); ?> WIB</p>
            </div>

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
            ?>

            <span class="px-3 py-1.5 text-xs font-black rounded-full border uppercase tracking-wider <?php echo e($statusBadgeClass); ?>">
                Status: <?php echo e($statusLabel); ?>

            </span>
        </div>

        <div class="space-y-6">
            
            <!-- Store Card -->
            <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-6 space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-sand-200">
                    <div class="w-8 h-8 rounded-lg bg-teal-600 text-white flex items-center justify-center font-black text-xs shrink-0">
                        <?php echo e(strtoupper(substr($order->store->name ?? 'SEAPEDIA', 0, 2))); ?>

                    </div>
                    <div>
                        <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider"><?php echo e($order->store->name ?? 'Toko Seapedia'); ?></h3>
                        <p class="text-[10px] text-sand-500 font-medium flex items-center gap-1">
                            <svg class="w-3 h-3 text-sand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            <?php echo e($order->store->location ?? 'Indonesia'); ?>

                        </p>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="divide-y divide-sand-150 space-y-3 divide-y-0">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-4 py-2">
                            <div class="w-14 h-14 rounded-xl border border-sand-200 overflow-hidden shrink-0 bg-sand-100">
                                <?php if($item->product && $item->product->image_src): ?>
                                    <img src="<?php echo e($item->product->image_src); ?>" alt="<?php echo e($item->product_name); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-sand-400 font-bold text-[10px]">NO IMG</div>
                                <?php endif; ?>
                            </div>

                            <div class="flex-grow min-w-0">
                                <h4 class="text-xs font-bold text-navy-900 truncate"><?php echo e($item->product_name); ?></h4>
                                <div class="flex items-center justify-between mt-1">
                                    <span class="text-xs text-sand-500 font-medium"><?php echo e($item->quantity); ?> x Rp <?php echo e(number_format($item->product_price, 0, ',', '.')); ?></span>
                                    <span class="text-xs font-black text-teal-700">Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Address & Delivery Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Delivery Address -->
                <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-6 space-y-3">
                    <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider pb-2 border-b border-sand-200">Alamat Pengiriman</h3>
                    <?php if($order->address): ?>
                        <p class="text-xs font-bold text-navy-900"><?php echo e($order->address->label); ?></p>
                        <p class="text-xs text-sand-600 leading-relaxed"><?php echo e($order->address->address); ?></p>
                    <?php else: ?>
                        <p class="text-xs text-sand-500 font-medium">Alamat pengiriman tidak ditemukan.</p>
                    <?php endif; ?>
                </div>

                <!-- Delivery Method -->
                <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-6 space-y-3">
                    <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider pb-2 border-b border-sand-200">Info Kurir & Pengiriman</h3>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-sand-500 font-medium">Layanan Kurir</span>
                            <span class="font-bold text-navy-900 uppercase"><?php echo e(str_replace('_', ' ', $order->delivery_method)); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sand-500 font-medium">Metode Pembayaran</span>
                            <span class="font-bold text-teal-700 uppercase">SEAPEDIA WALLET</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Payment Summary -->
            <div class="bg-white rounded-[20px] border border-sand-300 p-6 shadow-warm space-y-3">
                <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider pb-2 border-b border-sand-200">Rincian Pembayaran</h3>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between text-sand-600 font-medium">
                        <span>Subtotal Produk</span>
                        <span class="font-bold text-navy-900">Rp <?php echo e(number_format($order->subtotal, 0, ',', '.')); ?></span>
                    </div>
                    <div class="flex justify-between text-sand-600 font-medium">
                        <span>Ongkos Kirim</span>
                        <span class="font-bold text-navy-900">Rp <?php echo e(number_format($order->delivery_fee, 0, ',', '.')); ?></span>
                    </div>
                    <div class="flex justify-between text-sand-600 font-medium">
                        <span>PPN (12%)</span>
                        <span class="font-bold text-navy-900">Rp <?php echo e(number_format($order->ppn_amount, 0, ',', '.')); ?></span>
                    </div>
                    <div class="pt-2 border-t border-sand-200 flex justify-between items-center">
                        <span class="text-xs font-black text-navy-900">Total Pembayaran</span>
                        <span class="text-base font-black text-teal-700">Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
                    </div>
                </div>
            </div>

            <!-- Status Timeline History -->
            <div class="bg-white rounded-[20px] border border-sand-300 p-6 shadow-warm space-y-4">
                <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider pb-2 border-b border-sand-200">Riwayat Status Pesanan</h3>

                <div class="space-y-4 relative before:absolute before:inset-0 before:left-3.5 before:w-0.5 before:bg-sand-200">
                    <?php $__currentLoopData = $order->statusHistories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="relative flex items-start gap-4">
                            <div class="w-7 h-7 rounded-full bg-teal-600 text-white flex items-center justify-center font-bold text-xs shrink-0 z-10 shadow-xs">
                                ✓
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-navy-900 uppercase tracking-wider">
                                    <?php echo e(str_replace('_', ' ', $history->status)); ?>

                                </p>
                                <?php if($history->note): ?>
                                    <p class="text-xs text-sand-600 mt-0.5"><?php echo e($history->note); ?></p>
                                <?php endif; ?>
                                <p class="text-[10px] text-sand-400 font-medium mt-1">
                                    <?php echo e($history->created_at->translatedFormat('d M Y, H:i')); ?> WIB
                                </p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dini/Sites/seapedia/resources/views/buyer/orders/show.blade.php ENDPATH**/ ?>