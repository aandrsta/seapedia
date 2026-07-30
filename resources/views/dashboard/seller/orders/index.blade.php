@extends('layouts.dashboard')

@section('title', 'Pesanan Masuk - Seller SEAPEDIA')
@section('page_title', 'Pesanan Masuk Toko')

@section('content')
<div class="space-y-6 animate-cinematic" x-data="{ processModalOpen: false, selectedOrderId: null, selectedOrderNumber: '' }">
    
    <!-- Top Summary Banner -->
    <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0 shadow-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-black text-navy-900 tracking-tight">Manajemen Pesanan Toko</h2>
                <p class="text-xs text-sand-500 font-medium">Pantau pesanan masuk dari pembeli, siapkan pengemasan, dan serahkan ke kurir pengiriman.</p>
            </div>
        </div>
        
        <div class="flex items-center gap-2">
            <span class="px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-black flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                {{ $pendingCount }} Pesanan Perlu Diproses
            </span>
        </div>
    </div>

    <!-- Status Navigation Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none border-b border-sand-300">
        <a href="{{ route('seller.orders.index', ['status' => 'all']) }}" 
           class="px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all whitespace-nowrap {{ $statusFilter === 'all' ? 'bg-navy-900 text-white shadow-warm' : 'bg-white text-navy-700 hover:bg-sand-100 border border-sand-200' }}">
            Semua ({{ $totalCount }})
        </a>
        <a href="{{ route('seller.orders.index', ['status' => 'perlu_diproses']) }}" 
           class="px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all whitespace-nowrap flex items-center gap-2 {{ $statusFilter === 'perlu_diproses' || $statusFilter === 'sedang_dikemas' ? 'bg-amber-500 text-white shadow-warm' : 'bg-white text-navy-700 hover:bg-sand-100 border border-sand-200' }}">
            <span>Perlu Diproses</span>
            @if($pendingCount > 0)
                <span class="px-1.5 py-0.5 text-[10px] rounded-full {{ $statusFilter === 'perlu_diproses' ? 'bg-white text-amber-600' : 'bg-amber-100 text-amber-800' }}">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('seller.orders.index', ['status' => 'menunggu_pengirim']) }}" 
           class="px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all whitespace-nowrap flex items-center gap-2 {{ $statusFilter === 'menunggu_pengirim' ? 'bg-indigo-600 text-white shadow-warm' : 'bg-white text-navy-700 hover:bg-sand-100 border border-sand-200' }}">
            <span>Menunggu Kurir</span>
            @if($readyCount > 0)
                <span class="px-1.5 py-0.5 text-[10px] rounded-full {{ $statusFilter === 'menunggu_pengirim' ? 'bg-white text-indigo-700' : 'bg-indigo-100 text-indigo-800' }}">{{ $readyCount }}</span>
            @endif
        </a>
        <a href="{{ route('seller.orders.index', ['status' => 'sedang_dikirim']) }}" 
           class="px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all whitespace-nowrap flex items-center gap-2 {{ $statusFilter === 'sedang_dikirim' ? 'bg-blue-600 text-white shadow-warm' : 'bg-white text-navy-700 hover:bg-sand-100 border border-sand-200' }}">
            <span>Sedang Dikirim</span>
            @if($shippingCount > 0)
                <span class="px-1.5 py-0.5 text-[10px] rounded-full {{ $statusFilter === 'sedang_dikirim' ? 'bg-white text-blue-700' : 'bg-blue-100 text-blue-800' }}">{{ $shippingCount }}</span>
            @endif
        </a>
        <a href="{{ route('seller.orders.index', ['status' => 'pesanan_selesai']) }}" 
           class="px-4 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider transition-all whitespace-nowrap flex items-center gap-2 {{ $statusFilter === 'pesanan_selesai' ? 'bg-emerald-600 text-white shadow-warm' : 'bg-white text-navy-700 hover:bg-sand-100 border border-sand-200' }}">
            <span>Selesai</span>
            @if($completedCount > 0)
                <span class="px-1.5 py-0.5 text-[10px] rounded-full {{ $statusFilter === 'pesanan_selesai' ? 'bg-white text-emerald-700' : 'bg-emerald-100 text-emerald-800' }}">{{ $completedCount }}</span>
            @endif
        </a>
    </div>

    <!-- Order List -->
    <div class="space-y-4">
        @forelse($orders as $order)
            <div class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] space-y-4 hover:border-sand-400 transition-all">
                <!-- Order Header -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sand-200 pb-4">
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-mono font-bold text-navy-900 bg-sand-100 border border-sand-300 px-2.5 py-1 rounded-lg">
                            {{ $order->order_number }}
                        </span>
                        <span class="text-xs text-sand-500 font-medium">
                            {{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-xs text-sand-500 font-semibold">
                            Pembeli: <strong class="text-navy-900">{{ $order->buyer ? $order->buyer->name : 'Pembeli' }}</strong>
                        </span>
                        
                        @if($order->status === 'sedang_dikemas')
                            <span class="status-sedang-dikemas">📦 Perlu Diproses</span>
                        @elseif($order->status === 'menunggu_pengirim')
                            <span class="status-menunggu-pengirim">⏳ Menunggu Kurir Pickup</span>
                        @elseif($order->status === 'sedang_dikirim')
                            <span class="status-sedang-dikirim">🚚 Dalam Pengiriman</span>
                        @elseif($order->status === 'pesanan_selesai')
                            <span class="status-pesanan-selesai">✅ Selesai</span>
                        @else
                            <span class="badge-navy">{{ ucfirst($order->status) }}</span>
                        @endif
                    </div>
                </div>

                <!-- Shipping Address Summary -->
                @if($order->address)
                    <div class="text-xs bg-sand-50/70 p-3.5 rounded-xl border border-sand-200/80 flex items-start gap-2 text-sand-700">
                        <svg class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <div>
                            <span class="font-bold text-navy-800">Alamat Tujuan:</span> {{ $order->address->address }} ({{ $order->address->label }})
                        </div>
                    </div>
                @endif

                <!-- Items List -->
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between gap-4 py-1.5">
                            <div class="flex items-center gap-3">
                                @if($item->product && $item->product->image_src)
                                    <img src="{{ $item->product->image_src }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-xl object-cover border border-sand-200 shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-sand-100 text-sand-400 flex items-center justify-center shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="text-xs sm:text-sm font-bold text-navy-900">{{ $item->product_name }}</h4>
                                    <span class="text-xs text-sand-500 font-semibold">{{ $item->quantity }} x Rp {{ number_format($item->product_price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-navy-800">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <!-- Footer Summary & Actions -->
                <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-sand-200">
                    <div>
                        <span class="text-[10px] text-sand-500 font-bold uppercase tracking-wider block">TOTAL TRANSAKSI PESANAN</span>
                        <span class="text-lg font-black text-teal-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        <span class="text-[10px] text-sand-400 font-medium ml-1.5">(Termasuk Ongkir Rp {{ number_format($order->delivery_fee, 0, ',', '.') }})</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('seller.orders.show', $order->id) }}" class="btn btn-ghost btn-sm rounded-xl text-xs font-bold border border-sand-300">
                            Rincian Pesanan
                        </a>

                        @if($order->status === 'sedang_dikemas')
                            <button @click="processModalOpen = true; selectedOrderId = {{ $order->id }}; selectedOrderNumber = '{{ $order->order_number }}'" 
                                    class="btn btn-primary btn-sm rounded-xl text-xs font-black shadow-md flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Proses &amp; Siapkan Pengiriman
                            </button>
                        @elseif($order->status === 'menunggu_pengirim')
                            <span class="text-xs text-indigo-700 font-bold bg-indigo-50 px-3 py-1.5 rounded-xl border border-indigo-200 inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 animate-spin text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Menunggu Kurir SEAPEDIA Mengambil Barang
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="py-16 text-center bg-white rounded-[20px] border border-sand-300 shadow-warm">
                <div class="w-16 h-16 bg-sand-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-sand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <h3 class="text-lg font-black text-navy-800">Tidak Ada Pesanan</h3>
                <p class="text-sand-600 text-xs font-medium mt-1">Belum ada pesanan masuk dengan status ini.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif

    <!-- Process Order Confirmation Modal -->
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
                Apakah Anda yakin telah mengemas pesanan <strong class="text-navy-900" x-text="selectedOrderNumber"></strong> dengan rapi dan aman? 
                Setelah diproses, sistem akan secara otomatis memanggil <strong>Kurir SEAPEDIA</strong> untuk mengambil pesanan dari lokasi toko Anda.
            </p>

            <form :action="'/seller/orders/' + selectedOrderId + '/process'" method="POST" class="space-y-4">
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
