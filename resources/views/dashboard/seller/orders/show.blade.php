@extends('layouts.dashboard')

@section('title', 'Detail Pesanan #' . $order->order_number . ' - SEAPEDIA')
@section('page_title', 'Rincian Pesanan Toko')

@section('content')
<div class="space-y-6 animate-cinematic max-w-5xl mx-auto" x-data="{ processModalOpen: false }">
    
    <!-- Top Bar Navigation & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <a href="{{ route('seller.orders.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-sand-600 hover:text-navy-900 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"></path></svg>
            Kembali
        </a>

        <div class="flex items-center gap-3">
            @if($order->status === 'sedang_dikemas')
                <button @click="processModalOpen = true" class="btn btn-primary btn-sm rounded-xl text-xs font-black shadow-md flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Proses &amp; Siapkan Pengiriman
                </button>
            @endif
        </div>
    </div>

    <!-- Main Order Overview Header -->
    <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-sand-200 pb-4">
            <div>
                <span class="text-[10px] font-black uppercase tracking-widest text-teal-600">NOMOR PESANAN</span>
                <h2 class="text-2xl font-black text-navy-900 font-mono tracking-tight">{{ $order->order_number }}</h2>
                <p class="text-xs text-sand-500 font-medium mt-0.5">Dibuat pada: {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            <div class="text-right">
                <span class="text-[10px] font-black uppercase tracking-widest text-sand-400 block mb-1">STATUS SAAT INI</span>
                @if($order->status === 'sedang_dikemas')
                    <span class="status-sedang-dikemas">📦 Perlu Diproses</span>
                @elseif($order->status === 'menunggu_pengirim')
                    <span class="status-menunggu-pengirim">⏳ Menunggu Kurir Pickup</span>
                @elseif($order->status === 'sedang_dikirim')
                    <span class="status-sedang-dikirim">🚚 Dalam Pengiriman</span>
                @elseif($order->status === 'pesanan_selesai')
                    <span class="status-pesanan-selesai">✅ Pesanan Selesai</span>
                @else
                    <span class="badge-navy">{{ ucfirst($order->status) }}</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
            <div class="p-3.5 rounded-xl bg-sand-50 border border-sand-200">
                <span class="text-[9px] font-black text-sand-400 uppercase tracking-widest block mb-0.5">PEMBELI</span>
                <p class="text-xs font-bold text-navy-900">{{ $order->buyer ? $order->buyer->name : '-' }}</p>
                <p class="text-[11px] text-sand-500 font-mono">{{ $order->buyer ? $order->buyer->email : '-' }}</p>
            </div>
            <div class="p-3.5 rounded-xl bg-sand-50 border border-sand-200">
                <span class="text-[9px] font-black text-sand-400 uppercase tracking-widest block mb-0.5">METODE PENGIRIMAN</span>
                <p class="text-xs font-bold text-navy-900 uppercase tracking-wider">{{ str_replace('_', ' ', $order->delivery_method ?: 'kurir_seapedia') }}</p>
                <p class="text-[11px] text-teal-700 font-semibold">Ongkir: Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</p>
            </div>
            <div class="p-3.5 rounded-xl bg-sand-50 border border-sand-200">
                <span class="text-[9px] font-black text-sand-400 uppercase tracking-widest block mb-0.5">TOTAL TAGIHAN</span>
                <p class="text-base font-black text-teal-700">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                <p class="text-[10px] text-emerald-600 font-bold">Lunas (Via Wallet SEAPEDIA)</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Products & Timeline -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Items Purchased Card -->
            <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] space-y-4">
                <h3 class="text-sm font-black text-navy-900 uppercase tracking-wider border-b border-sand-200 pb-3">Daftar Barang Dipesan</h3>
                
                <div class="divide-y divide-sand-150">
                    @foreach($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between gap-4 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3.5">
                                @if($item->product && $item->product->image_src)
                                    <img src="{{ $item->product->image_src }}" alt="{{ $item->product_name }}" class="w-14 h-14 rounded-xl object-cover border border-sand-200 shrink-0">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-sand-100 text-sand-400 flex items-center justify-center shrink-0">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    </div>
                                @endif
                                <div class="space-y-0.5">
                                    <h4 class="text-xs sm:text-sm font-bold text-navy-900">{{ $item->product_name }}</h4>
                                    <span class="text-xs text-sand-500 font-semibold block">
                                        {{ $item->quantity }} x Rp {{ number_format($item->product_price, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-navy-900">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Financial Calculation Breakdown -->
                <div class="bg-sand-50 p-4 rounded-xl border border-sand-200 space-y-2 text-xs pt-3">
                    <div class="flex items-center justify-between text-sand-600">
                        <span>Subtotal Produk</span>
                        <span class="font-bold text-navy-800">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sand-600">
                        <span>Biaya Pengiriman (Ongkir)</span>
                        <span class="font-bold text-navy-800">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                    </div>
                    @if($order->ppn_amount > 0)
                        <div class="flex items-center justify-between text-sand-600">
                            <span>PPN</span>
                            <span class="font-bold text-navy-800">Rp {{ number_format($order->ppn_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between text-navy-900 font-black text-sm pt-2 border-t border-sand-200">
                        <span>Total Pembayaran</span>
                        <span class="text-teal-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Status History Timeline -->
            <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] space-y-4">
                <h3 class="text-sm font-black text-navy-900 uppercase tracking-wider border-b border-sand-200 pb-3">Riwayat &amp; Lacak Pesanan</h3>

                <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-sand-300">
                    @forelse($order->statusHistories as $history)
                        <div class="relative group">
                            <div class="absolute -left-[23px] top-1 w-3.5 h-3.5 rounded-full bg-teal-500 border-2 border-white shadow-xs"></div>
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="text-xs font-bold text-navy-900 uppercase tracking-wider">{{ str_replace('_', ' ', $history->status) }}</h4>
                                    <span class="text-[10px] text-sand-400 font-mono">{{ $history->created_at->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                                <p class="text-xs text-sand-600 font-medium mt-1">{{ $history->note }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-sand-500 font-medium">Belum ada riwayat perubahan status.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Buyer Info & Delivery Address -->
        <div class="space-y-6">
            <!-- Shipping Address Card -->
            <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] space-y-4">
                <h3 class="text-sm font-black text-navy-900 uppercase tracking-wider border-b border-sand-200 pb-3">Tujuan Pengiriman</h3>
                
                @if($order->address)
                    <div class="space-y-2 text-xs">
                        <span class="px-2 py-0.5 bg-teal-50 text-teal-700 border border-teal-200 rounded font-bold uppercase text-[10px]">
                            {{ $order->address->label }}
                        </span>
                        <p class="font-bold text-navy-900 text-sm mt-1">{{ $order->buyer ? $order->buyer->name : 'Penerima' }}</p>
                        <p class="text-sand-700 leading-relaxed font-medium bg-sand-50 p-3 rounded-xl border border-sand-200">
                            {{ $order->address->address }}
                        </p>
                    </div>
                @else
                    <p class="text-xs text-sand-500 font-medium">Alamat pengiriman tidak ditemukan.</p>
                @endif
            </div>

            <!-- Driver / Courier Info Card -->
            <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] space-y-4">
                <h3 class="text-sm font-black text-navy-900 uppercase tracking-wider border-b border-sand-200 pb-3">Kurir Pengiriman</h3>

                @if($order->delivery && $order->delivery->driver)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-teal-500 text-white flex items-center justify-center font-bold text-xs shrink-0">
                            {{ strtoupper(substr($order->delivery->driver->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-xs font-bold text-navy-900">{{ $order->delivery->driver->name }}</p>
                            <p class="text-[10px] text-sand-500">Kurir SEAPEDIA (Tersambung)</p>
                        </div>
                    </div>
                @elseif($order->status === 'menunggu_pengirim')
                    <div class="p-3 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-800 text-xs font-medium space-y-1">
                        <span class="font-bold flex items-center gap-1">
                            <svg class="w-4 h-4 text-indigo-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            Mencari Kurir SEAPEDIA
                        </span>
                        <p class="text-[11px] text-indigo-700">Pesanan telah masuk ke daftar penjemputan driver yang tersedia.</p>
                    </div>
                @else
                    <p class="text-xs text-sand-500 font-medium">Kurir belum dialokasikan untuk pesanan ini.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Process Order Modal -->
    <div x-show="processModalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-navy-950/70 backdrop-blur-xs"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="card p-6 bg-white border border-sand-300 shadow-warm-xl rounded-[24px] max-w-md w-full space-y-4 animate-cinematic" @click.away="processModalOpen = false">
            <div class="flex items-center justify-between border-b border-sand-200 pb-3">
                <h3 class="text-base font-black text-navy-900">Konfirmasi Pemrosesan Pesanan</h3>
                <button @click="processModalOpen = false" class="text-sand-400 hover:text-navy-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <p class="text-xs text-sand-600 leading-relaxed font-medium">
                Apakah Anda yakin telah mengemas pesanan <strong class="text-navy-900">{{ $order->order_number }}</strong> dengan rapi dan aman? 
                Setelah diproses, sistem akan secara otomatis memanggil <strong>Kurir SEAPEDIA</strong> untuk mengambil pesanan dari lokasi toko Anda.
            </p>

            <form action="{{ route('seller.orders.process', $order->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="note" class="label">Catatan Tambahan untuk Kurir (Opsional)</label>
                    <input type="text" id="note" name="note" class="input text-xs" placeholder="Contoh: Paket barang pecah belah, tolong hati-hati.">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="processModalOpen = false" class="btn btn-ghost text-xs">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary text-xs font-black px-5 shadow-md">
                        Proses &amp; Panggil Kurir
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
