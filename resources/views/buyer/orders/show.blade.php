@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->order_number . ' - SEAPEDIA')

@section('content')
<div class="bg-sand-50/50 py-10 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Button -->
        <div class="mb-8 flex items-center justify-between">
            <x-back-button :href="route('buyer.orders.index')" label="Kembali" />
            <span class="text-xs font-bold text-sand-500 uppercase tracking-widest font-mono">#{{ $order->order_number }}</span>
        </div>

        <div class="mb-8 flex items-center justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-2xl font-black text-navy-900 tracking-tight">Detail Pesanan</h1>
                <p class="text-xs text-sand-500 font-medium mt-1">Dibuat pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            @php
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
            @endphp

            <span class="px-3 py-1.5 text-xs font-black rounded-full border uppercase tracking-wider {{ $statusBadgeClass }}">
                Status: {{ $statusLabel }}
            </span>
        </div>

        <div class="space-y-6">
            
            <!-- Store Card -->
            <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-6 space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-sand-200">
                    <div class="w-9 h-9 rounded-lg overflow-hidden border border-sand-200 shrink-0 bg-teal-600 text-white flex items-center justify-center font-black text-xs">
                        @if($order->store && $order->store->logo_url)
                            <img src="{{ $order->store->logo_url }}" alt="{{ $order->store->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($order->store->name ?? 'SEAPEDIA', 0, 2)) }}
                        @endif
                    </div>
                    <div>
                        <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider">{{ $order->store->name ?? 'Toko Seapedia' }}</h3>
                        <p class="text-[10px] text-sand-500 font-medium flex items-center gap-1">
                            <svg class="w-3 h-3 text-sand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                            {{ $order->store->location ?? 'Indonesia' }}
                        </p>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="divide-y divide-sand-150 space-y-3 divide-y-0">
                    @foreach($order->items as $item)
                        <div class="flex items-center gap-4 py-2">
                            <div class="w-14 h-14 rounded-xl border border-sand-200 overflow-hidden shrink-0 bg-sand-100">
                                @if($item->product && $item->product->image_src)
                                    <img src="{{ $item->product->image_src }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-sand-400 font-bold text-[10px]">NO IMG</div>
                                @endif
                            </div>

                            <div class="flex-grow min-w-0">
                                <h4 class="text-xs font-bold text-navy-900 truncate">{{ $item->product_name }}</h4>
                                <div class="flex items-center justify-between mt-1">
                                    <span class="text-xs text-sand-500 font-medium">{{ $item->quantity }} x Rp {{ number_format($item->product_price, 0, ',', '.') }}</span>
                                    <span class="text-xs font-black text-teal-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Address & Delivery Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Delivery Address -->
                <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-6 space-y-3">
                    <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider pb-2 border-b border-sand-200">Alamat Pengiriman</h3>
                    @if($order->address)
                        <p class="text-xs font-bold text-navy-900">{{ $order->address->label }}</p>
                        <p class="text-xs text-sand-600 leading-relaxed">{{ $order->address->address }}</p>
                    @else
                        <p class="text-xs text-sand-500 font-medium">Alamat pengiriman tidak ditemukan.</p>
                    @endif
                </div>

                <!-- Delivery Method -->
                <div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-6 space-y-3">
                    <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider pb-2 border-b border-sand-200">Info Kurir & Pengiriman</h3>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-sand-500 font-medium">Layanan Kurir</span>
                            <span class="font-bold text-navy-900 uppercase">{{ str_replace('_', ' ', $order->delivery_method) }}</span>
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
                        <span class="font-bold text-navy-900">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sand-600 font-medium">
                        <span>Ongkos Kirim</span>
                        <span class="font-bold text-navy-900">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sand-600 font-medium">
                        <span>PPN (12%)</span>
                        <span class="font-bold text-navy-900">Rp {{ number_format($order->ppn_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-2 border-t border-sand-200 flex justify-between items-center">
                        <span class="text-xs font-black text-navy-900">Total Pembayaran</span>
                        <span class="text-base font-black text-teal-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Status Timeline History -->
            <div class="bg-white rounded-[20px] border border-sand-300 p-6 shadow-warm space-y-4">
                <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider pb-2 border-b border-sand-200">Riwayat Status Pesanan</h3>

                <div class="space-y-4 relative before:absolute before:inset-0 before:left-3.5 before:w-0.5 before:bg-sand-200">
                    @foreach($order->statusHistories as $history)
                        <div class="relative flex items-start gap-4">
                            <div class="w-7 h-7 rounded-full bg-teal-600 text-white flex items-center justify-center font-bold text-xs shrink-0 z-10 shadow-xs">
                                ✓
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-navy-900 uppercase tracking-wider">
                                    {{ str_replace('_', ' ', $history->status) }}
                                </p>
                                @if($history->note)
                                    <p class="text-xs text-sand-600 mt-0.5">{{ $history->note }}</p>
                                @endif
                                <p class="text-[10px] text-sand-400 font-medium mt-1">
                                    {{ $history->created_at->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</div>

@if(session('payment_success'))
    <!-- Payment Success Animation Modal -->
    <div x-data="{ show: true }" 
         x-show="show" 
         x-cloak
         x-init="setTimeout(() => show = false, 4500)"
         class="fixed inset-0 z-[99999] flex items-center justify-center p-4 bg-navy-950/80 backdrop-blur-md"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">
        
        <div class="bg-white rounded-[28px] border border-sand-300 p-8 sm:p-10 text-center shadow-[0_25px_60px_rgba(0,0,0,0.3)] max-w-md w-full space-y-6 relative overflow-hidden animate-cinematic" @click.away="show = false">
            
            <!-- Confetti/Light Glow behind icon -->
            <div class="absolute -top-12 -left-12 w-40 h-40 bg-emerald-400/20 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-12 -right-12 w-40 h-40 bg-teal-400/20 rounded-full blur-2xl pointer-events-none"></div>

            <!-- Animated Success Checkmark Icon -->
            <div class="w-24 h-24 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mx-auto shadow-lg border-2 border-emerald-200/80 relative">
                <svg class="w-14 h-14" viewBox="0 0 52 52">
                    <circle class="animate-checkmark-circle" cx="26" cy="26" r="23" fill="none"/>
                    <path class="animate-checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" stroke="#10B981" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <div class="space-y-1.5">
                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                    TRANSAKSI PEMBAYARAN BERHASIL
                </span>
                <h2 class="text-2xl font-black text-navy-900 tracking-tight pt-2">Pembayaran Berhasil!</h2>
                <p class="text-xs text-sand-500 font-medium leading-relaxed max-w-xs mx-auto">
                    Saldo Wallet Anda telah terpotong. Pesanan <strong class="text-navy-900 font-mono">#{{ $order->order_number }}</strong> berhasil dibuat dan sedang diproses penjual.
                </p>
            </div>

            <div class="bg-sand-50 rounded-xl p-3.5 border border-sand-200 text-xs flex items-center justify-between">
                <span class="text-sand-500 font-bold">Total Pembayaran</span>
                <span class="font-black text-teal-700 text-sm">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>

            <button @click="show = false" class="btn btn-primary w-full py-3 text-xs font-black tracking-wider uppercase rounded-xl shadow-md">
                Lihat Detail Pesanan
            </button>
        </div>
    </div>

    <style>
        @keyframes checkmark-circle {
            0% { stroke-dashoffset: 166; }
            100% { stroke-dashoffset: 0; }
        }
        @keyframes checkmark-check {
            0% { stroke-dashoffset: 48; }
            100% { stroke-dashoffset: 0; }
        }
        .animate-checkmark-circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 3;
            stroke: #10B981;
            fill: none;
            animation: checkmark-circle 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        .animate-checkmark-check {
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: checkmark-check 0.4s cubic-bezier(0.65, 0, 0.45, 1) 0.5s forwards;
        }
    </style>
@endif
@endsection
