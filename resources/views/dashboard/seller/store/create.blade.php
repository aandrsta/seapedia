@extends('layouts.dashboard')

@section('title', 'Buat Profil Toko - SEAPEDIA')
@section('page_title', 'Daftarkan Toko Baru')

@section('content')
<div class="w-full max-w-2xl mx-auto">
    <div class="card p-8 bg-white border border-sand-300 shadow-warm">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-navy-800 mb-1">Pendaftaran Toko Baru</h2>
            <p class="text-xs text-sand-600">Buat identitas unik untuk toko Anda agar dikenal oleh calon pembeli di SEAPEDIA.</p>
        </div>

        <form action="{{ route('seller.store.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ logoPreview: null }">
            @csrf

            <!-- Store Logo Upload -->
            <div>
                <label class="label">Logo / Foto Toko</label>
                <div class="flex items-center gap-4 mt-2">
                    <div class="w-16 h-16 rounded-xl border border-sand-300 bg-sand-100 flex items-center justify-center overflow-hidden shrink-0">
                        <template x-if="logoPreview">
                            <img :src="logoPreview" alt="Preview Logo" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!logoPreview">
                            <svg class="w-8 h-8 text-sand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.25a.75.75 0 01-.75-.75V8.25a.75.75 0 01.225-.53l7.5-7.5a.75.75 0 011.05 0l7.5 7.5a.75.75 0 01.225.53V20.25a.75.75 0 01-.75.75H13.5z"></path></svg>
                        </template>
                    </div>
                    <div>
                        <input type="file" id="logo" name="logo" class="hidden" accept="image/*" @change="
                            const file = $event.target.files[0];
                            if (file) {
                                logoPreview = URL.createObjectURL(file);
                            }
                        ">
                        <label for="logo" class="btn btn-secondary btn-sm text-xs font-bold px-3 py-2 cursor-pointer inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"></path></svg>
                            Pilih Logo Toko
                        </label>
                        <p class="text-[10px] text-sand-500 mt-1">PNG, JPG, WEBP hingga 2MB.</p>
                    </div>
                </div>
                @error('logo')
                    <p class="form-error mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Store Name -->
            <div>
                <label for="name" class="label">Nama Toko</label>
                <input type="text" id="name" name="name" 
                       value="{{ old('name') }}"
                       class="input @error('name') input-error @enderror" 
                       placeholder="Contoh: Toko Berkah Samudra" required autofocus>
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @else
                    <p class="text-[10px] text-sand-500 mt-1">Nama toko bersifat unik dan tidak dapat digunakan oleh toko lain.</p>
                @enderror
            </div>

            <!-- Store Description -->
            <div>
                <label for="description" class="label">Deskripsi Toko</label>
                <textarea id="description" name="description" rows="4" 
                          class="input @error('description') input-error @enderror" 
                          placeholder="Ceritakan tentang toko Anda, barang yang dijual, jam operasional, dll...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- Store Location (Cascading 4 Level) -->
            <div x-data="{
                provinces: [],
                regencies: [],
                districts: [],
                subdistricts: [],
                selectedProvince: '',
                selectedRegency: '',
                selectedDistrict: '',
                selectedSubdistrict: '',
                selectedCityId: '',
                street: '',
                loadingRegencies: false,
                loadingDistricts: false,
                loadingSubdistricts: false,

                init() {
                    this.fetchProvinces();
                },

                async fetchProvinces() {
                    const cachedProvinces = localStorage.getItem('seapedia_provinces');
                    if (cachedProvinces) {
                        try { this.provinces = JSON.parse(cachedProvinces); return; } catch(e) {}
                    }
                    try {
                        const res = await fetch('/api/location/provinces');
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            this.provinces = data;
                            localStorage.setItem('seapedia_provinces', JSON.stringify(data));
                        }
                    } catch (e) {}
                },

                async fetchRegencies() {
                    this.regencies = []; this.districts = []; this.subdistricts = [];
                    this.selectedRegency = ''; this.selectedDistrict = ''; this.selectedSubdistrict = ''; this.selectedCityId = '';
                    if (!this.selectedProvince) return;
                    const prov = this.provinces.find(p => p.province === this.selectedProvince);
                    if (!prov) return;

                    const cacheKey = `seapedia_regencies_${prov.province_id}`;
                    const cachedRegencies = localStorage.getItem(cacheKey);
                    if (cachedRegencies) {
                        try { this.regencies = JSON.parse(cachedRegencies); return; } catch(e) {}
                    }

                    this.loadingRegencies = true;
                    try {
                        const res = await fetch(`/api/location/regencies/${prov.province_id}`);
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            this.regencies = data;
                            localStorage.setItem(cacheKey, JSON.stringify(data));
                        }
                    } catch (e) {} finally { this.loadingRegencies = false; }
                },

                async fetchDistricts() {
                    this.districts = []; this.subdistricts = [];
                    this.selectedDistrict = ''; this.selectedSubdistrict = '';
                    const reg = this.regencies.find(r => r.city_name === this.selectedRegency);
                    if (reg) { this.selectedCityId = reg.city_id; } else { this.selectedCityId = ''; return; }

                    const cacheKey = `seapedia_districts_${reg.city_id}`;
                    const cachedDistricts = localStorage.getItem(cacheKey);
                    if (cachedDistricts) {
                        try { this.districts = JSON.parse(cachedDistricts); return; } catch(e) {}
                    }

                    this.loadingDistricts = true;
                    try {
                        const res = await fetch(`/api/location/districts/${reg.city_id}`);
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            this.districts = data;
                            localStorage.setItem(cacheKey, JSON.stringify(data));
                        }
                    } catch (e) {} finally { this.loadingDistricts = false; }
                },

                async fetchSubdistricts() {
                    this.subdistricts = []; this.selectedSubdistrict = '';
                    const dist = this.districts.find(d => d.district === this.selectedDistrict);
                    if (!dist) return;

                    const cacheKey = `seapedia_subdistricts_${dist.district_id}`;
                    const cachedSubdistricts = localStorage.getItem(cacheKey);
                    if (cachedSubdistricts) {
                        try { this.subdistricts = JSON.parse(cachedSubdistricts); return; } catch(e) {}
                    }

                    this.loadingSubdistricts = true;
                    try {
                        const res = await fetch(`/api/location/subdistricts/${dist.district_id}`);
                        const data = await res.json();
                        if (Array.isArray(data) && data.length > 0) {
                            this.subdistricts = data;
                            localStorage.setItem(cacheKey, JSON.stringify(data));
                        }
                    } catch (e) {} finally { this.loadingSubdistricts = false; }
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
                }
            }" class="space-y-4 pt-4 border-t border-sand-200">
                <h3 class="text-sm font-black text-navy-800 uppercase tracking-wider">Lokasi / Alamat Asal Pengiriman Toko</h3>
                <p class="text-[11px] text-sand-500 font-medium -mt-2">Digunakan untuk menghitung ongkos kirim pengiriman barang dari toko Anda.</p>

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
                    <label class="block text-xs font-bold text-navy-700 mb-1">Alamat Fisik Toko / Patokan <span class="text-coral-500">*</span></label>
                    <input type="text" x-model="street" placeholder="Jl. Dermaga Nelayan No. 8, Blok A2" required
                        class="w-full px-4 py-2.5 bg-sand-50 border border-sand-300 rounded-xl text-xs font-medium text-navy-800 focus:outline-none focus:border-teal-500 focus:bg-white transition-all">
                </div>

                <input type="hidden" name="city_id" :value="selectedCityId">
                <input type="hidden" name="address" :value="fullAddress || street">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-sand-200">
                <a href="{{ route('dashboard.seller') }}" class="btn btn-ghost">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    Daftarkan Toko
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
