<?php $__env->startSection('title', 'Checkout Pesanan - SEAPEDIA'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-sand-50/50 py-10 min-h-screen" x-data="{
    selectedAddressId: <?php echo e($selectedAddress ? $selectedAddress->id : 'null'); ?>,
    storeCourierOptions: <?php echo \Illuminate\Support\Js::from($storeCourierOptions)->toHtml() ?>,
    selectedCouriers: {
        <?php $__currentLoopData = $groupedCart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storeId => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $opts = $storeCourierOptions[$storeId] ?? [];
                $firstKey = !empty($opts) ? array_key_first($opts) : 'regular';
            ?>
            <?php echo e($storeId); ?>: '<?php echo e($firstKey); ?>',
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    },
    storeSubtotals: {
        <?php $__currentLoopData = $groupedCart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storeId => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo e($storeId); ?>: <?php echo e($items->sum(fn($i) => $i->product->price * $i->quantity)); ?>,
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    },
    walletBalance: <?php echo e($wallet->balance); ?>,
    
    get totalSubtotal() {
        let total = 0;
        for (let sId in this.storeSubtotals) {
            total += this.storeSubtotals[sId];
        }
        return total;
    },
    get totalDeliveryFee() {
        let total = 0;
        for (let sId in this.selectedCouriers) {
            let key = this.selectedCouriers[sId];
            if (this.storeCourierOptions[sId] && this.storeCourierOptions[sId][key]) {
                total += this.storeCourierOptions[sId][key].fee;
            }
        }
        return total;
    },
    get totalPpn() {
        return Math.round((this.totalSubtotal + this.totalDeliveryFee) * 0.12);
    },
    get grandTotal() {
        return this.totalSubtotal + this.totalDeliveryFee + this.totalPpn;
    },
    get isWalletSufficient() {
        return this.walletBalance >= this.grandTotal;
    },
    formatRupiah(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
    }
}">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb & Header -->
        <div class="mb-8 flex items-center justify-between">
            <?php if (isset($component)) { $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.back-button','data' => ['href' => route('cart.index'),'label' => 'Kembali ke Keranjang']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('cart.index')),'label' => 'Kembali ke Keranjang']); ?>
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
            <span class="text-xs font-bold text-sand-500 uppercase tracking-widest">CHECKOUT PEMBAYARAN</span>
        </div>

        <div class="mb-8">
            <h1 class="text-3xl font-black text-navy-900 tracking-tight">Checkout Pesanan</h1>
            <p class="text-xs text-sand-500 font-medium mt-1">Periksa kembali alamat pengiriman, kurir toko, dan rincian pembayaran Anda.</p>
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

        <form action="<?php echo e(route('checkout.process')); ?>" method="POST" id="checkout-form">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="cart_item_ids" value="<?php echo e(is_array($selectedItemIds) ? implode(',', $selectedItemIds) : $selectedItemIds); ?>">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Left Side: Address & Store Products -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Section 1: Alamat Pengiriman -->
                    <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-sand-200 pb-3">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center font-black text-xs">1</span>
                                <h2 class="text-sm font-black text-navy-900 uppercase tracking-wider">Alamat Pengiriman</h2>
                            </div>
                            <a href="<?php echo e(route('buyer.addresses.index')); ?>" class="text-xs font-bold text-teal-600 hover:text-teal-700 underline flex items-center gap-1">
                                + Tambah Alamat Baru
                            </a>
                        </div>

                        <?php if($addresses->isEmpty()): ?>
                            <div class="p-4 bg-coral-50 border border-coral-200 rounded-xl text-center">
                                <p class="text-xs text-coral-700 font-bold mb-2">Anda belum memiliki alamat pengiriman tersimpan.</p>
                                <a href="<?php echo e(route('buyer.addresses.index')); ?>" class="btn btn-secondary btn-sm rounded-lg text-xs font-bold">
                                    Kelola & Tambah Alamat
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="space-y-3">
                                <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="block cursor-pointer">
                                        <div class="p-4 rounded-xl border transition-all flex items-start gap-3"
                                             :class="selectedAddressId == <?php echo e($addr->id); ?> ? 'border-teal-500 bg-teal-50/20 shadow-xs' : 'border-sand-200 bg-white hover:border-sand-300'">
                                            <input type="radio" name="delivery_address_id" value="<?php echo e($addr->id); ?>"
                                                x-model="selectedAddressId"
                                                class="mt-1 text-teal-600 focus:ring-teal-500">
                                            <div class="flex-grow min-w-0">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <span class="text-xs font-black text-navy-900"><?php echo e($addr->label); ?></span>
                                                    <?php if($addr->is_default): ?>
                                                        <span class="px-2 py-0.5 bg-teal-100 text-teal-700 text-[9px] font-black rounded-full uppercase">Utama</span>
                                                    <?php endif; ?>
                                                </div>
                                                <p class="text-xs text-sand-600 font-medium leading-relaxed">
                                                    <?php echo e($addr->address); ?>

                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Section 2: Daftar Toko & Produk + Opsi Kurir Binderbyte -->
                    <?php $__currentLoopData = $groupedCart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storeId => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $firstProduct = $items->first()->product;
                            $store = $firstProduct->store ?? null;
                            $storeName = $store ? $store->name : 'Toko Seapedia';
                            $storeLocation = $store ? $store->location : 'Indonesia';
                            $storeSubtotal = $items->sum(fn($i) => $i->product->price * $i->quantity);
                            $opts = $storeCourierOptions[$storeId] ?? [];
                        ?>

                        <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm overflow-hidden space-y-4 p-6">
                            <!-- Store Header -->
                            <div class="flex items-center gap-3 pb-3 border-b border-sand-200">
                                <div class="w-8 h-8 rounded-lg bg-teal-600 text-white flex items-center justify-center font-black text-xs shrink-0">
                                    <?php echo e(strtoupper(substr($storeName, 0, 2))); ?>

                                </div>
                                <div>
                                    <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider"><?php echo e($storeName); ?></h3>
                                    <p class="text-[10px] text-sand-500 font-medium flex items-center gap-1">
                                        <svg class="w-3 h-3 text-sand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                        </svg>
                                        <?php echo e($storeLocation); ?>

                                    </p>
                                </div>
                            </div>

                            <!-- Products List -->
                            <div class="divide-y divide-sand-150 space-y-3 divide-y-0">
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center gap-4 py-2">
                                        <div class="w-14 h-14 rounded-xl border border-sand-200 overflow-hidden shrink-0 bg-sand-100">
                                            <?php if($item->product->image_src): ?>
                                                <img src="<?php echo e($item->product->image_src); ?>" alt="<?php echo e($item->product->name); ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <div class="w-full h-full flex items-center justify-center text-sand-400 font-bold text-[10px]">NO IMG</div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="flex-grow min-w-0">
                                            <h4 class="text-xs font-bold text-navy-900 truncate"><?php echo e($item->product->name); ?></h4>
                                            <div class="flex items-center justify-between mt-1">
                                                <span class="text-xs text-sand-500 font-medium"><?php echo e($item->quantity); ?> x Rp <?php echo e(number_format($item->product->price, 0, ',', '.')); ?></span>
                                                <span class="text-xs font-black text-teal-700">Rp <?php echo e(number_format($item->product->price * $item->quantity, 0, ',', '.')); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <!-- Opsi Pengiriman SEAPEDIA Logistics Per Toko -->
                            <div class="pt-4 border-t border-sand-150 bg-sand-50/60 p-4 rounded-xl space-y-2">
                                <label class="block text-[11px] font-bold text-navy-900 uppercase tracking-wider">Metode Pengiriman</label>
                                <select name="couriers[<?php echo e($storeId); ?>]" 
                                    x-model="selectedCouriers[<?php echo e($storeId); ?>]"
                                    class="w-full bg-white border border-sand-300 rounded-xl text-xs font-bold text-navy-900 p-2.5 focus:ring-teal-500 focus:border-teal-500">
                                    <?php $__currentLoopData = $opts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cKey => $cOpt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cKey); ?>">
                                            <?php echo e($cOpt['name']); ?> - Rp <?php echo e(number_format($cOpt['fee'], 0, ',', '.')); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

                <!-- Right Side: Order Summary Box & Wallet Payment -->
                <div class="bg-white rounded-[20px] border border-sand-300 p-6 shadow-warm space-y-6 sticky top-24">
                    <h3 class="text-sm font-black text-navy-800 uppercase tracking-wider pb-3 border-b border-sand-200">Ringkasan Pembayaran</h3>

                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between text-sand-600 font-medium">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-navy-900" x-text="formatRupiah(totalSubtotal)"></span>
                        </div>
                        <div class="flex items-center justify-between text-sand-600 font-medium">
                            <span>Total Ongkos Kirim</span>
                            <span class="font-bold text-navy-900" x-text="formatRupiah(totalDeliveryFee)"></span>
                        </div>
                        <div class="flex items-center justify-between text-sand-600 font-medium">
                            <span>PPN (12%)</span>
                            <span class="font-bold text-navy-900" x-text="formatRupiah(totalPpn)"></span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-sand-200 flex items-center justify-between">
                        <span class="text-xs font-black text-navy-900">Total Pembayaran</span>
                        <span class="text-lg font-black text-teal-700" x-text="formatRupiah(grandTotal)"></span>
                    </div>

                    <!-- Payment Method Section (Wallet) -->
                    <div class="p-4 rounded-xl border border-sand-200 bg-sand-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black text-sand-500 uppercase tracking-wider">Metode Pembayaran</span>
                            <span class="px-2 py-0.5 bg-teal-100 text-teal-700 text-[9px] font-black rounded-full">SEAPEDIA WALLET</span>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <span class="text-xs text-sand-600 font-medium">Saldo Wallet Anda</span>
                            <span class="text-xs font-black text-navy-900">Rp <?php echo e(number_format($wallet->balance, 0, ',', '.')); ?></span>
                        </div>

                        <!-- Status Saldo -->
                        <div x-show="!isWalletSufficient" class="p-2.5 bg-coral-50 border border-coral-200 rounded-lg text-center">
                            <p class="text-[11px] text-coral-700 font-bold">Saldo Wallet tidak mencukupi.</p>
                            <a href="<?php echo e(route('buyer.wallet')); ?>" class="text-[10px] font-black text-coral-600 underline block mt-1 hover:text-coral-800">
                                Top Up Wallet Sekarang →
                            </a>
                        </div>
                    </div>

                    <button type="submit" 
                        class="btn btn-primary btn-lg w-full rounded-xl text-xs font-black tracking-wider flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all active:scale-95"
                        :disabled="!isWalletSufficient || !selectedAddressId"
                        :class="{ 'opacity-50 cursor-not-allowed': !isWalletSufficient || !selectedAddressId }">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        BAYAR SEKARANG
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dini/Sites/seapedia/resources/views/buyer/checkout/index.blade.php ENDPATH**/ ?>