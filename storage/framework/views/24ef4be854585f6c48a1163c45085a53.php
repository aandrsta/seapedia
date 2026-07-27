<?php $__env->startSection('title', 'Alamat Pengiriman - SEAPEDIA'); ?>

<?php $__env->startSection('content'); ?>
    <section class="bg-sand-100 py-16 min-h-[calc(100vh-16rem)]" x-data="{ 
                showModal: false, 
                editMode: false, 
                formAction: '<?php echo e(route('buyer.addresses.store')); ?>', 
                label: '', 
                street: '', 
                selectedCityId: '',
                isDefault: false,

                // Binderbyte & Local Hybrid Location API State
                provinces: [],
                regencies: [],
                districts: [],
                subdistricts: [],
                selectedProvince: '',
                selectedRegency: '',
                selectedDistrict: '',
                selectedSubdistrict: '',
                loadingRegencies: false,
                loadingDistricts: false,
                loadingSubdistricts: false,

                init() {
                    // Lazy load: Hanya dipanggil ketika modal Tambah/Edit Alamat dibuka
                },

                async fetchProvinces() {
                    const cachedProvinces = localStorage.getItem('seapedia_provinces');
                    if (cachedProvinces) {
                        try {
                            this.provinces = JSON.parse(cachedProvinces);
                            return;
                        } catch (e) {
                            localStorage.removeItem('seapedia_provinces');
                        }
                    }

                    try {
                        const res = await fetch('/api/location/provinces');
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            this.provinces = data;
                            localStorage.setItem('seapedia_provinces', JSON.stringify(data));
                        }
                    } catch (e) {
                        console.error('Failed fetching provinces', e);
                    }
                },

                async fetchRegencies() {
                    this.regencies = [];
                    this.districts = [];
                    this.subdistricts = [];
                    this.selectedRegency = '';
                    this.selectedDistrict = '';
                    this.selectedSubdistrict = '';
                    this.selectedCityId = '';
                    if (!this.selectedProvince) return;

                    const prov = this.provinces.find(p => p.province === this.selectedProvince);
                    if (!prov) return;

                    const cacheKey = `seapedia_regencies_${prov.province_id}`;
                    const cachedRegencies = localStorage.getItem(cacheKey);
                    if (cachedRegencies) {
                        try {
                            this.regencies = JSON.parse(cachedRegencies);
                            return;
                        } catch (e) {
                            localStorage.removeItem(cacheKey);
                        }
                    }

                    this.loadingRegencies = true;
                    try {
                        const res = await fetch(`/api/location/regencies/${prov.province_id}`);
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            this.regencies = data;
                            localStorage.setItem(cacheKey, JSON.stringify(data));
                        }
                    } catch (e) {
                        console.error('Failed fetching regencies', e);
                    } finally {
                        this.loadingRegencies = false;
                    }
                },

                async fetchDistricts() {
                    this.districts = [];
                    this.subdistricts = [];
                    this.selectedDistrict = '';
                    this.selectedSubdistrict = '';
                    
                    const reg = this.regencies.find(r => r.city_name === this.selectedRegency);
                    if (reg) {
                        this.selectedCityId = reg.city_id;
                    } else {
                        this.selectedCityId = '';
                        return;
                    }

                    const cacheKey = `seapedia_districts_${reg.city_id}`;
                    const cachedDistricts = localStorage.getItem(cacheKey);
                    if (cachedDistricts) {
                        try {
                            this.districts = JSON.parse(cachedDistricts);
                            return;
                        } catch (e) {
                            localStorage.removeItem(cacheKey);
                        }
                    }

                    this.loadingDistricts = true;
                    try {
                        const res = await fetch(`/api/location/districts/${reg.city_id}`);
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            this.districts = data;
                            localStorage.setItem(cacheKey, JSON.stringify(data));
                        }
                    } catch (e) {
                        console.error('Failed fetching districts', e);
                    } finally {
                        this.loadingDistricts = false;
                    }
                },

                async fetchSubdistricts() {
                    this.subdistricts = [];
                    this.selectedSubdistrict = '';

                    const dist = this.districts.find(d => d.district === this.selectedDistrict);
                    if (!dist) return;

                    const cacheKey = `seapedia_subdistricts_${dist.district_id}`;
                    const cachedSubdistricts = localStorage.getItem(cacheKey);
                    if (cachedSubdistricts) {
                        try {
                            this.subdistricts = JSON.parse(cachedSubdistricts);
                            return;
                        } catch (e) {
                            localStorage.removeItem(cacheKey);
                        }
                    }

                    this.loadingSubdistricts = true;
                    try {
                        const res = await fetch(`/api/location/subdistricts/${dist.district_id}`);
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            this.subdistricts = data;
                            localStorage.setItem(cacheKey, JSON.stringify(data));
                        }
                    } catch (e) {
                        console.error('Failed fetching subdistricts', e);
                    } finally {
                        this.loadingSubdistricts = false;
                    }
                },

                get fullAddress() {
                    if (this.selectedProvince || this.selectedRegency || this.selectedDistrict || this.selectedSubdistrict) {
                        let parts = [];
                        if (this.street) parts.push(this.street);
                        if (this.selectedSubdistrict) parts.push('Kel. ' + this.selectedSubdistrict);
                        if (this.selectedDistrict) parts.push('Kec. ' + this.selectedDistrict);
                        if (this.selectedRegency) parts.push(this.selectedRegency);
                        if (this.selectedProvince) parts.push(this.selectedProvince);
                        return parts.join(', ');
                    }
                    return this.street || '';
                },

                openAddModal() {
                    this.fetchProvinces();
                    this.editMode = false;
                    this.formAction = '<?php echo e(route('buyer.addresses.store')); ?>';
                    this.label = '';
                    this.street = '';
                    this.selectedProvince = '';
                    this.selectedRegency = '';
                    this.selectedDistrict = '';
                    this.selectedSubdistrict = '';
                    this.selectedCityId = '';
                    this.regencies = [];
                    this.districts = [];
                    this.subdistricts = [];
                    this.isDefault = false;
                    this.showModal = true;
                },

                openEditModal(id, label, fullAddress, isDef) {
                    this.fetchProvinces();
                    this.editMode = true;
                    this.formAction = '<?php echo e(url('buyer/addresses')); ?>/' + id;
                    this.label = label;

                    // Ekstrak bagian jalan utama jika alamat lama tersimpan lengkap
                    let mainStreet = fullAddress || '';
                    if (mainStreet.includes(', Kel. ')) {
                        mainStreet = mainStreet.split(', Kel. ')[0];
                    } else if (mainStreet.includes(', Kec. ')) {
                        mainStreet = mainStreet.split(', Kec. ')[0];
                    }
                    this.street = mainStreet;

                    this.selectedProvince = '';
                    this.selectedRegency = '';
                    this.selectedDistrict = '';
                    this.selectedSubdistrict = '';
                    this.selectedCityId = '';
                    this.regencies = [];
                    this.districts = [];
                    this.subdistricts = [];
                    this.isDefault = isDef;
                    this.showModal = true;
                }
             }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Breadcrumb & Header -->
            <div class="mb-8 flex items-center justify-between">
                <?php if (isset($component)) { $__componentOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5c84f04e4e4c3f6b2afa5416a6776687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.back-button','data' => ['href' => route('profile'),'label' => 'Kembali ke Profil']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('back-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('profile')),'label' => 'Kembali ke Profil']); ?>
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
                <button @click="openAddModal()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all transform active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Alamat Baru
                </button>
            </div>

            <div class="mb-10 text-left animate-cinematic">
                <span class="text-[10px] font-black uppercase tracking-widest text-teal-600 block mb-2">SEAPEDIA
                    ADDRESSES</span>
                <h1 class="text-4xl font-black text-navy-800 tracking-tight">Daftar Alamat Pengiriman</h1>
                <p class="text-xs text-sand-500 font-medium mt-1 leading-relaxed">
                    Kelola alamat tujuan untuk pengiriman produk dan pesanan Anda di Seapedia.
                </p>
            </div>

            <!-- Alert Component -->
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

            <?php if($addresses->isEmpty()): ?>
                <div class="card p-12 bg-white border border-sand-300 shadow-warm rounded-[20px] text-center">
                    <div class="w-16 h-16 bg-teal-50 text-teal-600 rounded-2xl mx-auto flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-navy-800">Belum ada alamat pengiriman</h3>
                    <p class="text-xs text-sand-500 mt-1 mb-6">Tambahkan alamat pertama Anda untuk memudahkan proses pembelian
                        barang.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div
                            class="card p-6 bg-white border <?php echo e($item->is_default ? 'border-teal-500 ring-2 ring-teal-500/20' : 'border-sand-300'); ?> shadow-warm rounded-[20px] flex flex-col justify-between relative transition-all hover:shadow-md">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="text-xs font-black text-navy-800 uppercase tracking-wider"><?php echo e($item->label); ?></span>
                                        <?php if($item->is_default): ?>
                                            <span
                                                class="px-2.5 py-0.5 bg-teal-100 text-teal-700 text-[10px] font-black rounded-full uppercase tracking-wider">Utama</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <p class="text-xs text-navy-700 font-medium leading-relaxed mb-6"><?php echo e($item->address); ?></p>
                            </div>

                            <div class="pt-4 border-t border-sand-200 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <button
                                        @click="openEditModal(<?php echo e($item->id); ?>, '<?php echo e(addslashes($item->label)); ?>', '<?php echo e(addslashes($item->address)); ?>', <?php echo e($item->is_default ? 'true' : 'false'); ?>)"
                                        class="px-3 py-1.5 bg-teal-50 hover:bg-teal-100 text-teal-700 font-bold text-xs rounded-xl transition-all duration-200 active:scale-95 border border-teal-200/60 shadow-sm flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                        Edit
                                    </button>
                                    <form action="<?php echo e(route('buyer.addresses.destroy', $item->id)); ?>" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus alamat ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                            class="px-3 py-1.5 bg-coral-50 hover:bg-coral-100 text-coral-700 font-bold text-xs rounded-xl transition-all duration-200 active:scale-95 border border-coral-200/60 shadow-sm flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>

                                <?php if(!$item->is_default): ?>
                                    <form action="<?php echo e(route('buyer.addresses.setDefault', $item->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" 
                                            class="px-3.5 py-1.5 bg-sand-100 hover:bg-sand-200 text-navy-800 font-bold text-xs rounded-xl transition-all duration-200 active:scale-95 border border-sand-300/80 shadow-sm flex items-center gap-1">
                                            Set Utama
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- Reusable Modal Form Tambah/Edit Alamat -->
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['show' => 'showModal','maxWidth' => 'max-w-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show' => 'showModal','maxWidth' => 'max-w-lg']); ?>
             <?php $__env->slot('header', null, []); ?> 
                <h3 class="text-base font-black text-navy-800"
                    x-text="editMode ? 'Edit Alamat Pengiriman' : 'Tambah Alamat Pengiriman Baru'"></h3>
             <?php $__env->endSlot(); ?>

            <form :action="formAction" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-navy-700 mb-1">Label Alamat (cth: Rumah, Kantor)</label>
                    <input type="text" name="label" x-model="label" required placeholder="Rumah Utama"
                        class="w-full px-4 py-2.5 bg-sand-50 border border-sand-300 rounded-xl text-xs font-bold text-navy-800 focus:outline-none focus:border-teal-500 focus:bg-white transition-all">
                </div>

                <!-- Location Select (Cascading 4 Level: Provinsi -> Kota -> Kecamatan -> Kelurahan) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- Provinsi -->
                    <div>
                        <label class="block text-[11px] font-bold text-navy-700 mb-1">Provinsi <span class="text-coral-500">*</span></label>
                        <select x-model="selectedProvince" @change="fetchRegencies()" required
                            class="w-full px-3 py-2 bg-sand-50 border border-sand-300 rounded-xl text-xs font-medium text-navy-800 focus:outline-none focus:border-teal-500">
                            <option value="">-- Pilih Provinsi --</option>
                            <template x-for="p in provinces" :key="p.province_id">
                                <option :value="p.province" x-text="p.province"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Kota/Kabupaten -->
                    <div>
                        <label class="block text-[11px] font-bold text-navy-700 mb-1">Kota/Kabupaten <span class="text-coral-500">*</span></label>
                        <select x-model="selectedRegency" @change="fetchDistricts()" required
                            :disabled="!selectedProvince || loadingRegencies"
                            class="w-full px-3 py-2 bg-sand-50 border border-sand-300 rounded-xl text-xs font-medium text-navy-800 focus:outline-none focus:border-teal-500 disabled:opacity-50">
                            <option value="">-- Pilih Kota/Kabupaten --</option>
                            <template x-for="r in regencies" :key="r.city_id">
                                <option :value="r.city_name" x-text="r.city_name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Kecamatan -->
                    <div>
                        <label class="block text-[11px] font-bold text-navy-700 mb-1">Kecamatan <span class="text-coral-500">*</span></label>
                        <select x-model="selectedDistrict" @change="fetchSubdistricts()" required
                            :disabled="!selectedRegency || loadingDistricts"
                            class="w-full px-3 py-2 bg-sand-50 border border-sand-300 rounded-xl text-xs font-medium text-navy-800 focus:outline-none focus:border-teal-500 disabled:opacity-50">
                            <option value="">-- Pilih Kecamatan --</option>
                            <template x-for="d in districts" :key="d.district_id">
                                <option :value="d.district" x-text="d.district"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Kelurahan/Desa -->
                    <div>
                        <label class="block text-[11px] font-bold text-navy-700 mb-1">Kelurahan / Desa <span class="text-coral-500">*</span></label>
                        <select x-model="selectedSubdistrict" required
                            :disabled="!selectedDistrict || loadingSubdistricts"
                            class="w-full px-3 py-2 bg-sand-50 border border-sand-300 rounded-xl text-xs font-medium text-navy-800 focus:outline-none focus:border-teal-500 disabled:opacity-50">
                            <option value="">-- Pilih Kelurahan --</option>
                            <template x-for="s in subdistricts" :key="s.subdistrict_id">
                                <option :value="s.subdistrict" x-text="s.subdistrict"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-navy-700 mb-1">Jalan / Detail Alamat</label>
                    <input type="text" x-model="street" placeholder="Jl. Bahari No. 12, RT 01 / RW 03" required
                        class="w-full px-4 py-2.5 bg-sand-50 border border-sand-300 rounded-xl text-xs font-medium text-navy-800 focus:outline-none focus:border-teal-500 focus:bg-white transition-all">
                </div>

                <!-- Hidden Input untuk database -->
                <input type="hidden" name="city_id" :value="selectedCityId">
                <input type="hidden" name="address" :value="fullAddress || street">

                <div>
                    <label class="block text-[11px] font-bold text-sand-400 mb-1">Pratinjau Alamat Lengkap:</label>
                    <div class="p-3 bg-sand-100/70 rounded-xl text-xs font-semibold text-navy-800 leading-relaxed border border-sand-200"
                        x-text="fullAddress || 'Alamat belum diisi lengkap'"></div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" id="is_default" name="is_default" value="1" x-model="isDefault"
                        class="w-4 h-4 text-teal-600 rounded border-sand-300 focus:ring-teal-500">
                    <label for="is_default" class="text-xs font-bold text-navy-700 cursor-pointer">Jadikan Alamat Utama
                        / Default</label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6">
                    <button type="button" @click="showModal = false"
                        class="px-4 py-2 bg-sand-100 hover:bg-sand-200 text-sand-700 font-bold text-xs rounded-xl shadow-sm transition-all duration-200 active:scale-95">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs rounded-xl shadow-warm transition-all duration-200 active:scale-95">
                        Simpan Alamat
                    </button>
                </div>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dini/Sites/seapedia/resources/views/buyer/addresses/index.blade.php ENDPATH**/ ?>