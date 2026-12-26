@extends('layouts.dashboard')

@section('title', 'Seller Dashboard - SEAPEDIA')
@section('page_title', 'Profil Toko')

@section('content')
<div class="space-y-8 animate-cinematic">
    
    <!-- Hero Banner Card -->
    <div class="card p-8 bg-gradient-to-br from-navy-900 via-navy-950 to-navy-900 text-white border border-navy-800 shadow-warm-lg rounded-[24px] relative overflow-hidden">
        <div class="absolute inset-0 dot-pattern opacity-10 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-teal-500/20 border border-teal-500/30 text-teal-400 flex items-center justify-center shrink-0 shadow-lg">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 0-.75-.75h-1.5a.75.75 0 0 0-.75.75V21m-3 0h9.75M3.75 21h16.5M3.75 9h16.5m-16.5 0L5.47 4.72A1.5 1.5 0 0 1 6.87 3.75h10.26a1.5 1.5 0 0 1 1.4 0.97L20.25 9m-16.5 0v10.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V9" />
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-teal-400">SELLER DASHBOARD</span>
                    <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white mt-0.5">Portal Penjual SEAPEDIA</h2>
                    <p class="text-xs text-sand-300 font-medium mt-1">Kelola identitas toko, atur katalog produk, dan pantau statistik bisnis Anda.</p>
                </div>
            </div>

            @if(auth()->user()->store)
                <a href="{{ route('stores.show', auth()->user()->store->id) }}" class="btn btn-primary btn-sm rounded-xl text-xs font-black px-5 inline-flex items-center gap-2 self-start md:self-auto shrink-0 shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Lihat Toko Publik
                </a>
            @endif
        </div>
    </div>

    <!-- Store Profile Status -->
    @if(auth()->user()->store)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Info Box -->
            <div class="lg:col-span-2 card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] space-y-6">
                <div class="flex items-center gap-5 border-b border-sand-150 pb-5">
                    @if(auth()->user()->store->logo_url)
                        <img src="{{ auth()->user()->store->logo_url }}" alt="{{ auth()->user()->store->name }}" class="w-20 h-20 rounded-2xl object-cover border-2 border-teal-500/40 shadow-md shrink-0">
                    @else
                        <div class="w-20 h-20 rounded-2xl bg-teal-600 text-white flex items-center justify-center font-black text-2xl uppercase shrink-0 shadow-md border-2 border-teal-500/40">
                            {{ strtoupper(substr(auth()->user()->store->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="space-y-1">
                        <span class="text-[10px] font-black uppercase tracking-widest text-sand-400">NAMA TOKO RESMI</span>
                        <h3 class="text-2xl font-black text-navy-900 tracking-tight">{{ auth()->user()->store->name }}</h3>
                        <p class="text-xs text-sand-500 font-semibold flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                            {{ auth()->user()->store->location ?? 'Indonesia' }}
                        </p>
                    </div>
                </div>

                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-sand-400 mb-1.5">DESKRIPSI TOKO</h4>
                    <p class="text-xs sm:text-sm text-sand-700 leading-relaxed font-medium bg-sand-50/60 p-4 rounded-xl border border-sand-200/80">
                        {{ auth()->user()->store->description ?? 'Belum ada deskripsi toko yang ditambahkan.' }}
                    </p>
                </div>
            </div>
            
            <!-- Right Status Box -->
            <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] flex flex-col justify-between space-y-6">
                <div>
                    <h4 class="text-[10px] font-black text-sand-400 uppercase tracking-widest mb-3">STATUS MITRA</h4>
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-black text-emerald-800 uppercase tracking-wider block">TOKO AKTIF</span>
                            <span class="text-[10px] text-emerald-600 font-medium">Siap Menerima Pesanan</span>
                        </div>
                        <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                    </div>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('seller.store.edit') }}" class="btn btn-secondary btn-md w-full rounded-xl text-xs font-black tracking-wider flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"></path></svg>
                        EDIT PROFIL TOKO
                    </a>
                    <p class="text-[10px] text-sand-400 text-center font-mono">
                        Terdaftar: {{ auth()->user()->store->created_at->translatedFormat('d M Y') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Metrics & Actions -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] flex items-center justify-between gap-4 hover:border-teal-500/40 transition-all">
                <div class="space-y-1">
                    <span class="text-[10px] font-black text-sand-400 uppercase tracking-widest block">KATALOG SAYA</span>
                    <p class="text-2xl font-black text-navy-900">{{ auth()->user()->store->products->count() }} <span class="text-xs font-semibold text-sand-500">Produk</span></p>
                </div>
                <a href="{{ route('seller.products.index') }}" class="btn btn-primary btn-sm rounded-xl text-xs font-black tracking-wider px-5">
                    KELOLA PRODUK
                </a>
            </div>

            @php
                $sellerOrdersCount = auth()->user()->store ? \App\Models\Order::where('store_id', auth()->user()->store->id)->count() : 0;
                $sellerPendingCount = auth()->user()->store ? \App\Models\Order::where('store_id', auth()->user()->store->id)->where('status', 'sedang_dikemas')->count() : 0;
            @endphp
            <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] flex items-center justify-between gap-4 hover:border-teal-500/40 transition-all">
                <div class="space-y-1">
                    <span class="text-[10px] font-black text-sand-400 uppercase tracking-widest block flex items-center gap-1.5">
                        TOTAL PESANAN TOKO
                        @if($sellerPendingCount > 0)
                            <span class="px-1.5 py-0.5 rounded-full bg-amber-500 text-white font-black text-[9px]">{{ $sellerPendingCount }} Perlu Diproses</span>
                        @endif
                    </span>
                    <p class="text-2xl font-black text-navy-900">{{ $sellerOrdersCount }} <span class="text-xs font-semibold text-sand-500">Pesanan</span></p>
                </div>
                <a href="{{ route('seller.orders.index') }}" class="btn btn-secondary btn-sm rounded-xl text-xs font-black tracking-wider px-5">
                    LIHAT PESANAN
                </a>
            </div>
        </div>
    @else
        <!-- Store creation placeholder -->
        <div class="card p-10 bg-white border border-coral-200 shadow-warm rounded-[24px] flex flex-col items-center text-center space-y-4">
            <div class="w-16 h-16 rounded-full bg-coral-50 text-coral-500 flex items-center justify-center shadow-xs">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 0-.75-.75h-1.5a.75.75 0 0 0-.75.75V21m-3 0h9.75M3.75 21h16.5M3.75 9h16.5m-16.5 0L5.47 4.72A1.5 1.5 0 0 1 6.87 3.75h10.26a1.5 1.5 0 0 1 1.4 0.97L20.25 9m-16.5 0v10.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V9" /></svg>
            </div>
            <div>
                <h4 class="text-xl font-black text-navy-900 tracking-tight">Toko Belum Terdaftar</h4>
                <p class="text-xs text-sand-500 font-medium max-w-md mt-1 leading-relaxed">Anda belum memiliki profil toko di SEAPEDIA. Silakan lengkapi pendaftaran toko untuk mulai berjualan dan menambah produk.</p>
            </div>
            <a href="{{ route('seller.store.create') }}" class="btn btn-primary btn-md rounded-xl text-xs font-black tracking-widest px-6 shadow-md">
                BUAT PROFIL TOKO SEKARANG
            </a>
        </div>
    @endif
</div>
@endsection
