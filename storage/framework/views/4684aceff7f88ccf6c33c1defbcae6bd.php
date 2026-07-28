<?php $__env->startSection('title', 'Profil Saya - SEAPEDIA'); ?>

<?php $__env->startSection('content'); ?>
<section class="bg-sand-100 py-16 min-h-[calc(100vh-16rem)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Premium Onboarding Alert -->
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

        <!-- Profile Page Main Header -->
        <div class="mb-10 text-left animate-cinematic">
            <span class="text-[10px] font-black uppercase tracking-widest text-teal-600 block mb-2">MY ACCOUNT</span>
            <h1 class="text-4xl font-black text-navy-800 tracking-tight">Profil Pengguna</h1>
            <p class="text-xs text-sand-500 font-medium mt-1 leading-relaxed">
                Kelola data akun, verifikasi peran aktif Anda, dan tinjau ringkasan saldo keuangan di ekosistem Seapedia.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Panel: User Profile Summary & Avatar Upload -->
            <div class="lg:col-span-1 space-y-6">
                <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] flex flex-col items-center text-center animate-cinematic delay-100" x-data="{ avatarPreview: '<?php echo e($user->avatar_url); ?>' }">
                    <form action="<?php echo e(route('profile.update')); ?>" method="POST" enctype="multipart/form-data" class="w-full flex flex-col items-center">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Avatar Container with Upload Overlay -->
                        <div class="relative group mb-4">
                            <template x-if="avatarPreview">
                                <img :src="avatarPreview" alt="<?php echo e($user->name); ?>" class="w-24 h-24 rounded-full object-cover shadow-warm border-2 border-teal-500">
                            </template>
                            <template x-if="!avatarPreview">
                                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-teal-400 to-teal-600 text-white flex items-center justify-center font-black text-3xl shadow-warm">
                                    <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

                                </div>
                            </template>

                            <label for="avatar-input" class="absolute inset-0 rounded-full bg-navy-950/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer text-white text-xs font-bold gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"></path></svg>
                            </label>
                            <input type="file" id="avatar-input" name="avatar" class="hidden" accept="image/*" @change="
                                const file = $event.target.files[0];
                                if (file) {
                                    avatarPreview = URL.createObjectURL(file);
                                }
                            ">
                        </div>

                        <!-- User Name Edit -->
                        <div class="w-full mb-2">
                            <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" class="input text-center text-lg font-black text-navy-900 py-1" placeholder="Nama Lengkap" required>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-[10px] text-coral-500 font-medium mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-[10px] text-coral-500 font-medium mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <p class="text-xs text-sand-500 font-semibold mb-4">@ <?php echo e($user->username); ?></p>

                        <button type="submit" class="btn btn-primary btn-sm w-full text-[10px] font-black uppercase tracking-wider py-2">
                            Simpan Perubahan Profile
                        </button>
                    </form>
                    
                    <div class="w-full border-t border-sand-200/80 my-4"></div>
                    
                    <div class="w-full text-left space-y-3">
                        <div>
                            <h4 class="text-[10px] font-bold text-sand-400 uppercase tracking-wider">Email Utama</h4>
                            <p class="text-xs font-semibold text-navy-800 break-all mt-0.5"><?php echo e($user->email); ?></p>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-bold text-sand-400 uppercase tracking-wider">Peran Aktif Saat Ini</h4>
                            <span class="inline-flex items-center text-[10px] font-black uppercase bg-teal-500/10 text-teal-700 border border-teal-200/50 px-2 py-0.5 mt-1 tracking-widest">
                                <?php echo e($activeRole); ?>

                            </span>
                        </div>
                    </div>

                    <?php if(count($roles) > 1): ?>
                        <div class="w-full mt-6">
                            <a href="<?php echo e(route('select-role')); ?>" class="btn btn-secondary btn-sm w-full font-black tracking-widest text-[9px] py-3 rounded-[10px]">
                                GANTI PERAN AKTIF
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Panel: Buyer financial summary + partnership CTA -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Buyer Financial Summary -->
                <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] animate-cinematic delay-200">
                    <h3 class="text-xs font-black text-navy-900 uppercase tracking-widest mb-4">Ringkasan Akun</h3>
                    
                    <div class="space-y-4">
                        <!-- Wallet Balance -->
                        <div class="flex items-center justify-between p-4 rounded-[14px] bg-teal-50/40 border border-teal-100/80">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 bg-teal-100 text-teal-600 rounded-[10px]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 12m18 0c0 .621-.504 1.125-1.125 1.125H3.375A1.125 1.125 0 012.25 12m18 0v1.5a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 13.5V12"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-navy-950 uppercase tracking-wider">Saldo Wallet</h4>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-black text-navy-900">
                                    Rp <?php echo e(number_format($user->wallet ? $user->wallet->balance : 0, 0, ',', '.')); ?>

                                </span>
                                <a href="<?php echo e(route('buyer.wallet')); ?>" class="text-[10px] text-teal-600 hover:text-teal-500 font-bold block mt-0.5 underline underline-offset-2 transition-colors">Top-up &amp; Detail</a>
                            </div>
                        </div>

                        <!-- Delivery Address -->
                        <div class="flex items-center justify-between p-4 rounded-[14px] bg-sand-50/50 border border-sand-200/80">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 bg-teal-100 text-teal-600 rounded-[10px]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-navy-950 uppercase tracking-wider">Alamat Pengiriman</h4>
                                </div>
                            </div>
                            <div class="text-right">
                                <a href="<?php echo e(route('buyer.addresses.index')); ?>" class="text-[10px] text-teal-600 hover:text-teal-500 font-bold block mt-0.5 underline underline-offset-2 transition-colors">Kelola Alamat</a>
                            </div>
                        </div>

                        <!-- Order History Count -->
                        <div class="flex items-center justify-between p-4 rounded-[14px] bg-sand-50/50 border border-sand-200/80">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 bg-sand-200 text-sand-500 rounded-[10px]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-black text-navy-950 uppercase tracking-wider">Riwayat Pesanan</h4>
                                    
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-sm font-black text-navy-900">
                                    <?php echo e($user->orders ? $user->orders->count() : 0); ?> Pesanan
                                </span>
                                <p class="text-[10px] text-sand-400 font-semibold mt-0.5">Lihat (Level 3)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Partnership CTA – w-fit agar lebar mengikuti konten card sendiri, bukan stretch kolom -->
                <?php if(!in_array('seller', $roles) || !in_array('driver', $roles)): ?>
                    <div class="w-100 animate-cinematic delay-300">
                        <div class="card p-6 bg-gradient-to-br from-navy-900 to-navy-950 text-white rounded-[20px] relative overflow-hidden shadow-warm-lg border border-navy-800">
                            <!-- Background Pattern -->
                            <div class="absolute inset-0 dot-pattern opacity-10 pointer-events-none"></div>
                            
                            <div class="relative z-10 space-y-4">
                                <div class="space-y-2">
                                    <span class="text-[9px] font-black uppercase tracking-widest text-teal-400">PARTNERSHIP OPPORTUNITY</span>
                                    <h3 class="text-xl font-black tracking-tight">Mulai Bisnis Anda<br>di SEAPEDIA.</h3>
                                    <p class="text-xs text-sand-300 leading-relaxed font-medium">
                                        Daftarkan diri sebagai Mitra Penjual atau<br>Kurir untuk membuka fitur eksklusif.
                                    </p>
                                </div>
                                <a href="<?php echo e(route('profile.partnership')); ?>" class="btn btn-primary inline-flex whitespace-nowrap text-xs font-black tracking-widest py-3 px-6 rounded-[10px] shadow-lg">
                                    DAFTAR MITRA SEKARANG
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card p-6 bg-teal-500/10 border border-teal-200/50 rounded-[20px] text-center animate-cinematic delay-300">
                        <p class="text-xs font-semibold text-teal-800">
                            Terima kasih! Anda telah terdaftar sebagai Mitra Penjual &amp; Kurir di ekosistem kelautan SEAPEDIA.
                        </p>
                    </div>
                <?php endif; ?>

            </div>

        </div>

    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dini/Sites/seapedia/resources/views/profile/index.blade.php ENDPATH**/ ?>