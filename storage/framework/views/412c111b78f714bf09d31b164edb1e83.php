<?php $__env->startSection('title', 'Keranjang Belanja - SEAPEDIA'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-sand-50/50 min-py-12 py-10" x-data="{
    selectedItems: {},
    itemsData: {
        <?php $__currentLoopData = $groupedCart->flatten(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo e($item->id); ?>: { price: <?php echo e($item->product->price); ?>, quantity: <?php echo e($item->quantity); ?>, stock: <?php echo e($item->product->stock); ?> },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    },
    init() {
        // Items are unchecked by default
    },
    toggleStore(storeId, itemIds, checked) {
        itemIds.forEach(id => {
            this.selectedItems[id] = checked;
        });
    },
    isStoreAllSelected(itemIds) {
        return itemIds.every(id => !!this.selectedItems[id]);
    },
    getSelectedItemsCount() {
        let count = 0;
        for (let id in this.selectedItems) {
            if (this.selectedItems[id] && this.itemsData[id]) {
                count += this.itemsData[id].quantity;
            }
        }
        return count;
    },
    getGrandTotal() {
        let total = 0;
        for (let id in this.selectedItems) {
            if (this.selectedItems[id] && this.itemsData[id]) {
                total += (this.itemsData[id].price * this.itemsData[id].quantity);
            }
        }
        return total;
    },
    getTotalCartItemsCount() {
        let count = 0;
        for (let id in this.itemsData) {
            count += this.itemsData[id].quantity;
        }
        return count;
    },
    updateNavbarBadge() {
        let total = this.getTotalCartItemsCount();
        let badge = document.getElementById('navbar-cart-badge');
        if (badge) {
            badge.innerText = total;
            if (total > 0) {
                badge.className = 'absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 bg-coral-500 text-white text-[9px] font-black rounded-full flex items-center justify-center leading-none animate-pulse shadow-sm';
            } else {
                badge.className = 'absolute -top-0.5 -right-0.5 w-4 h-4 bg-sand-300 text-navy-700 text-[9px] font-black rounded-full flex items-center justify-center leading-none';
            }
        }
    },
    async updateQty(itemId, newQty) {
        if (newQty < 1 || newQty > this.itemsData[itemId].stock) return;
        let oldQty = this.itemsData[itemId].quantity;
        this.itemsData[itemId].quantity = newQty;
        this.updateNavbarBadge();

        try {
            let res = await fetch(`/cart/${itemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json',
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: JSON.stringify({ quantity: newQty, _method: 'PUT' })
            });
            if (!res.ok) {
                this.itemsData[itemId].quantity = oldQty;
                this.updateNavbarBadge();
            }
        } catch(e) {
            this.itemsData[itemId].quantity = oldQty;
            this.updateNavbarBadge();
        }
    }
}">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Breadcrumb -->
        <div class="mb-8 flex items-center justify-between">
            <?php if (isset($component)) { $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.back-button','data' => ['href' => route('products.index'),'label' => 'Kembali ke Katalog']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('products.index')),'label' => 'Kembali ke Katalog']); ?>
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
            <span class="text-xs font-bold text-sand-500 uppercase tracking-widest" x-text="'KERANJANG (' + getTotalCartItemsCount() + ' ITEM)'">
                KERANJANG (<?php echo e($groupedCart->flatten()->sum('quantity')); ?> ITEM)
            </span>
        </div>

        <div class="mb-8">
            <h1 class="text-3xl font-black text-navy-900 tracking-tight">Keranjang Belanja Anda</h1>
            <p class="text-xs text-sand-500 font-medium mt-1">Produk Anda terkelompok berdasarkan toko penjual untuk pengiriman yang lebih transparan.</p>
        </div>

        <?php if($groupedCart->isEmpty()): ?>
            <!-- Empty Cart State -->
            <div class="bg-white rounded-[24px] border border-sand-300 p-12 text-center shadow-warm max-w-lg mx-auto my-8">
                <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mx-auto mb-4 text-teal-600">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-black text-navy-800">Keranjang Belanja Kosong</h3>
                <p class="text-xs text-sand-500 font-medium mt-1 mb-6">Anda belum menambahkan hasil laut atau produk apa pun ke keranjang.</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg rounded-xl text-xs font-black px-6 inline-flex items-center gap-2">
                    Mulai Belanja Sekarang
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Cart Items List (Grouped by Store) -->
                <div class="lg:col-span-2 space-y-6">
                    <?php $__currentLoopData = $groupedCart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storeId => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $firstProduct = $items->first()->product;
                            $store = $firstProduct->store ?? null;
                            $storeName = $store ? $store->name : 'Toko Seapedia';
                            $storeLocation = $store ? $store->location : 'Lokasi Asal Tidak Diketahui';
                            $itemIdsJson = json_encode($items->pluck('id')->toArray());
                        ?>

                        <!-- Store Group Card -->
                        <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm overflow-hidden transition-all">
                            
                            <!-- Store Header -->
                            <div class="p-4 bg-sand-50/80 border-b border-sand-200 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" 
                                        @change="toggleStore(<?php echo e($storeId); ?>, <?php echo e($itemIdsJson); ?>, $event.target.checked)"
                                        :checked="isStoreAllSelected(<?php echo e($itemIdsJson); ?>)"
                                        class="w-4 h-4 text-teal-600 rounded border-sand-300 focus:ring-teal-500 cursor-pointer">
                                    
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-black text-xs shrink-0">
                                            <?php echo e(strtoupper(substr($storeName, 0, 2))); ?>

                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h3 class="text-xs font-black text-navy-800 uppercase tracking-wider"><?php echo e($storeName); ?></h3>
                                                <span class="px-2 py-0.5 bg-teal-100 text-teal-700 text-[9px] font-bold rounded-full">Official Merchant</span>
                                            </div>
                                            <p class="text-[10px] text-sand-500 font-medium flex items-center gap-1 mt-0.5">
                                                <svg class="w-3 h-3 text-sand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                                </svg>
                                                <?php echo e($storeLocation); ?>

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Store Product Items -->
                            <div class="divide-y divide-sand-150 p-4 space-y-4 divide-y-0">
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center gap-4 py-3">
                                        <input type="checkbox" x-model="selectedItems[<?php echo e($item->id); ?>]"
                                            class="w-4 h-4 text-teal-600 rounded border-sand-300 focus:ring-teal-500 cursor-pointer">
                                        
                                        <!-- Product Image -->
                                        <a href="<?php echo e(route('products.show', $item->product->id)); ?>" class="w-16 h-16 rounded-xl border border-sand-200 overflow-hidden shrink-0 bg-sand-100">
                                            <?php if($item->product->image_src): ?>
                                                <img src="<?php echo e($item->product->image_src); ?>" alt="<?php echo e($item->product->name); ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <div class="w-full h-full flex items-center justify-center text-sand-400 font-bold text-xs">NO IMG</div>
                                            <?php endif; ?>
                                        </a>

                                        <!-- Product Details -->
                                        <div class="flex-grow min-w-0">
                                            <a href="<?php echo e(route('products.show', $item->product->id)); ?>" class="text-xs font-bold text-navy-800 hover:text-teal-600 line-clamp-1 transition-colors">
                                                <?php echo e($item->product->name); ?>

                                            </a>
                                            <p class="text-[11px] font-black text-teal-700 mt-0.5">
                                                Rp <?php echo e(number_format($item->product->price, 0, ',', '.')); ?>

                                            </p>

                                            <div class="flex items-center justify-between gap-3 mt-3">
                                                <!-- Update Quantity Controls (AJAX Dynamic) -->
                                                <div class="flex items-center border border-sand-300 rounded-lg bg-sand-50 p-0.5">
                                                    <button type="button" 
                                                        @click="updateQty(<?php echo e($item->id); ?>, itemsData[<?php echo e($item->id); ?>].quantity - 1)"
                                                        class="w-6 h-6 rounded bg-white border border-sand-200 text-navy-800 font-bold text-xs flex items-center justify-center hover:bg-sand-100 active:scale-95 disabled:opacity-30"
                                                        :disabled="itemsData[<?php echo e($item->id); ?>].quantity <= 1">
                                                        -
                                                    </button>
                                                    <input type="number" 
                                                        x-model.number="itemsData[<?php echo e($item->id); ?>].quantity"
                                                        @change="updateQty(<?php echo e($item->id); ?>, itemsData[<?php echo e($item->id); ?>].quantity)"
                                                        min="1" :max="itemsData[<?php echo e($item->id); ?>].stock"
                                                        class="w-10 text-center text-xs font-black text-navy-900 bg-transparent border-none focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                                    <button type="button" 
                                                        @click="updateQty(<?php echo e($item->id); ?>, itemsData[<?php echo e($item->id); ?>].quantity + 1)"
                                                        class="w-6 h-6 rounded bg-white border border-sand-200 text-navy-800 font-bold text-xs flex items-center justify-center hover:bg-sand-100 active:scale-95 disabled:opacity-30"
                                                        :disabled="itemsData[<?php echo e($item->id); ?>].quantity >= itemsData[<?php echo e($item->id); ?>].stock">
                                                        +
                                                    </button>
                                                </div>

                                                <!-- Delete Button -->
                                                <form action="<?php echo e(route('cart.destroy', $item->id)); ?>" method="POST" class="ml-auto">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="p-1 text-sand-400 hover:text-coral-600 transition-colors" title="Hapus dari keranjang">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <!-- Shopping Summary Box (Fixed Sidebar) -->
                <div class="bg-white rounded-[20px] border border-sand-300 p-6 shadow-warm space-y-5 sticky top-24">
                    <h3 class="text-sm font-black text-navy-800 uppercase tracking-wider pb-3 border-b border-sand-200">Ringkasan Belanja</h3>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex items-center justify-between text-sand-600 font-medium">
                            <span>Total Item Terpilih</span>
                            <span class="font-bold text-navy-800" x-text="getSelectedItemsCount() + ' Produk'">0 Produk</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-sand-200 flex items-center justify-between">
                        <span class="text-xs font-black text-navy-800">Total Harga</span>
                        <span class="text-base font-black text-teal-700" x-text="formatRupiah(getGrandTotal())">Rp 0</span>
                    </div>

                    <form action="<?php echo e(route('checkout.index')); ?>" method="GET" @submit="
                        let ids = Object.keys(selectedItems).filter(id => !!selectedItems[id]);
                        $refs.cartItemIdsInput.value = ids.join(',');
                    ">
                        <input type="hidden" name="cart_item_ids" x-ref="cartItemIdsInput">
                        <button type="submit" class="btn btn-primary btn-lg w-full rounded-xl text-xs font-black tracking-wider flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all active:scale-95"
                            :disabled="getSelectedItemsCount() === 0"
                            :class="{ 'opacity-50 cursor-not-allowed': getSelectedItemsCount() === 0 }">
                            CHECKOUT
                        </button>
                    </form>
                </div>

            </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dini/Sites/seapedia/resources/views/cart/index.blade.php ENDPATH**/ ?>