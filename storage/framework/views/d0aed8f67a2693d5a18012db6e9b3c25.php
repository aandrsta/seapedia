<?php $__env->startSection('title', $product->name . ' - SEAPEDIA'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Back Button -->
     <?php if (isset($component)) { $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.back-button','data' => ['href' => route('home'),'class' => 'mb-8','label' => 'Kembali ke Katalog']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('home')),'class' => 'mb-8','label' => 'Kembali ke Katalog']); ?>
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

    <!-- Product Grid Detail Container (Rounded Tokopedia-Style Layout) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Image & Actions Stack (2 Columns width on desktop) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Product Card Container -->
            <div class="bg-white rounded-[16px] border border-sand-200 shadow-[0_8px_24px_rgba(11,19,43,0.04)] p-6 sm:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Thumbnail -->
                    <div class="aspect-square bg-sand-50 rounded-[12px] overflow-hidden flex items-center justify-center border border-sand-200">
                        <?php if($product->image_src): ?>
                            <img src="<?php echo e($product->image_src); ?>" alt="<?php echo e($product->name); ?>" class="object-cover w-full h-full">
                        <?php else: ?>
                            <svg class="w-16 h-16 text-sand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"></path></svg>
                        <?php endif; ?>
                    </div>

                    <!-- Details -->
                    <div class="flex flex-col justify-between">
                        <div class="space-y-4">
                            <div>
                                <span class="text-[9px] font-black text-teal-600 uppercase tracking-widest block mb-1">RECOMMENDED GEAR</span>
                                <h1 class="text-2xl sm:text-3xl font-black text-navy-900 leading-tight"><?php echo e($product->name); ?></h1>
                            </div>

                            <p class="text-2xl font-black text-navy-900 leading-none">
                                Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?>

                            </p>

                            <!-- Status Badge -->
                            <div class="flex items-center gap-2">
                                <?php if($product->stock > 0): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-emerald-500/10 text-emerald-700 border border-emerald-500/20">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Stok Tersedia: <strong class="font-black text-navy-950"><?php echo e($product->stock); ?></strong>
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-coral-500/10 text-coral-700 border border-coral-500/20">
                                        <span class="w-2 h-2 rounded-full bg-coral-500"></span>
                                        Stok Habis
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Description -->
                            <div class="border-t border-sand-100 pt-4">
                                <h3 class="text-[10px] font-black text-navy-900 uppercase tracking-widest mb-1.5">Deskripsi Produk</h3>
                                <p class="text-xs text-sand-600 leading-relaxed whitespace-pre-line">
                                    <?php echo e($product->description ?? 'Tidak ada deskripsi untuk produk ini.'); ?>

                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Store Info & Checkout Panel Stack (1 Column width on desktop) -->
        <div class="space-y-6">
            
            <!-- Buy Box / Call to Action (Standard design) -->
            <div class="bg-white rounded-[16px] border border-sand-200 shadow-[0_8px_24px_rgba(11,19,43,0.04)] p-6 space-y-4">
                <span class="text-[9px] font-black text-sand-500 uppercase tracking-widest block">BELI PRODUK</span>
                
                <?php if(auth()->guard()->guest()): ?>
                    <div class="bg-sand-50 p-4 border border-sand-200 text-center space-y-3 rounded-[12px]">
                        <p class="text-xs text-sand-600 font-medium leading-tight">Mulai transaksi instan di SEAPEDIA.</p>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-secondary btn-sm rounded-[8px] text-center">MASUK</a>
                            <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-sm rounded-[8px] text-center">DAFTAR</a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php if(session('active_role') === 'buyer'): ?>
                        <form action="<?php echo e(route('cart.store')); ?>" method="POST" class="space-y-4" x-data="{ qty: 1, maxStock: <?php echo e($product->stock); ?> }">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                            
                            <div>
                                <label class="block text-xs font-bold text-navy-800 mb-1.5">Atur Jumlah Pembelian</label>
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center border border-sand-300 rounded-xl bg-sand-50 p-1">
                                        <button type="button" @click="if (qty > 1) qty--" 
                                            class="w-8 h-8 rounded-lg bg-white shadow-xs border border-sand-200 text-navy-800 font-black text-sm flex items-center justify-center hover:bg-sand-100 transition-all active:scale-95 disabled:opacity-40"
                                            :disabled="qty <= 1">
                                            -
                                        </button>
                                        <input type="number" name="quantity" x-model.number="qty" 
                                            @input="if (qty < 1 || !qty) qty = 1; if (qty > maxStock) qty = maxStock;"
                                            min="1" :max="maxStock"
                                            class="w-14 text-center text-xs font-black text-navy-900 bg-transparent border-none focus:ring-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                        <button type="button" @click="if (qty < maxStock) qty++" 
                                            class="w-8 h-8 rounded-lg bg-white shadow-xs border border-sand-200 text-navy-800 font-black text-sm flex items-center justify-center hover:bg-sand-100 transition-all active:scale-95 disabled:opacity-40"
                                            :disabled="qty >= maxStock">
                                            +
                                        </button>
                                    </div>
                                    <span class="text-xs text-sand-500 font-medium">Stok: <strong class="text-navy-800 font-bold" x-text="maxStock"></strong></span>
                                </div>
                            </div>

                            <button type="submit" 
                                class="btn btn-primary btn-lg w-full rounded-xl text-xs font-black tracking-wider flex items-center justify-center gap-2 shadow-md hover:shadow-lg transition-all active:scale-95"
                                :disabled="maxStock <= 0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                </svg>
                                + KERANJANG
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="p-4 bg-sand-50 border border-sand-200 rounded-[12px] text-center text-xs">
                            <p class="text-sand-600 font-medium">
                                Anda login sebagai <strong class="uppercase text-navy-900"><?php echo e(session('active_role')); ?></strong>.
                                Pembelian hanya untuk akun <strong>Pembeli</strong>.
                            </p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Redesigned Seller Section Profile Card (Tokopedia-Style rounded-[16px]) -->
            <div class="bg-white rounded-[16px] border border-sand-200 shadow-[0_8px_24px_rgba(11,19,43,0.04)] p-6 space-y-4">
                <div class="flex items-center gap-3">
                    <!-- Seller Store Logo / Avatar Box with Pulsing Green Border Ring -->
                    <div class="relative w-12 h-12 shrink-0">
                        <!-- Pulsing Outer Ring -->
                        <div class="absolute -inset-0.5 rounded-[12px] border-2 border-emerald-500 animate-pulse"></div>
                        <!-- Inner Image Box -->
                        <div class="relative w-12 h-12 rounded-[10px] overflow-hidden bg-navy-900 text-teal-400 flex items-center justify-center">
                            <?php if($product->store->logo_url): ?>
                                <img src="<?php echo e($product->store->logo_url); ?>" alt="<?php echo e($product->store->name); ?>" class="w-full h-full object-cover">
                            <?php elseif($product->store->user && $product->store->user->avatar_url): ?>
                                <img src="<?php echo e($product->store->user->avatar_url); ?>" alt="<?php echo e($product->store->name); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full bg-teal-600 text-white flex items-center justify-center font-black text-sm uppercase">
                                    <?php echo e(strtoupper(substr($product->store->name, 0, 2))); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[9px] font-black text-sand-500 uppercase tracking-widest block">INFORMASI SELLER</span>
                        <a href="<?php echo e(route('stores.show', $product->store->id)); ?>" class="text-sm font-black text-navy-900 hover:text-teal-600 transition-colors uppercase tracking-tight truncate block">
                            <?php echo e($product->store->name); ?>

                        </a>
                       
                    </div>
                </div>

                <p class="text-xs text-sand-600 leading-normal">
                    <?php echo e($product->store->description ?? 'Toko terpercaya penyedia produk kelautan berkualitas di SEAPEDIA.'); ?>

                </p>

                <!-- Store Metrics (Asymmetric clean table/grid layout) -->
                <div class="grid grid-cols-2 gap-4 pt-3 border-t border-sand-100">
                    <div>
                        <span class="text-[9px] font-black text-sand-400 uppercase tracking-widest block">JUMLAH PRODUK</span>
                        <span class="text-xs font-bold text-navy-900"><?php echo e($product->store->products->count()); ?> items</span>
                    </div>
                    <div>
                        <span class="text-[9px] font-black text-sand-400 uppercase tracking-widest block">RATING TOKO</span>
                        <span class="text-xs font-bold text-navy-900 flex items-center gap-1">
                            ⭐ <?php echo e(number_format($product->store->products->avg('rating') ?: 5.0, 1)); ?>

                            <span class="text-[10px] text-sand-400 font-medium">(<?php echo e($product->store->products->sum('sold_count')); ?> Terjual)</span>
                        </span>
                    </div>
                    <div>
                        <span class="text-[9px] font-black text-sand-400 uppercase tracking-widest block">BERGABUNG</span>
                        <span class="text-xs font-bold text-navy-900"><?php echo e($product->store->created_at->diffForHumans()); ?></span>
                    </div>
                    <div>
                        <span class="text-[9px] font-black text-sand-400 uppercase tracking-widest block">STATUS OPERASI</span>
                        <span class="text-xs font-bold text-emerald-600 tracking-wider uppercase flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            AKTIF
                        </span>
                    </div>
                </div>

                <!-- Visit Button (Rounded) -->
                <a href="<?php echo e(route('stores.show', $product->store->id)); ?>" class="btn btn-outline btn-sm w-full rounded-[8px] text-center font-black tracking-widest block py-2.5">
                    KUNJUNGI TOKO
                </a>
            </div>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dini/Sites/seapedia/resources/views/products/show.blade.php ENDPATH**/ ?>