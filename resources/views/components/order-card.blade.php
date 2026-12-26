@props(['order'])

@php
    $statusBadgeClass = match ($order->status) {
        'sedang_dikemas' => 'bg-amber-100 text-amber-800 border-amber-200',
        'menunggu_pengirim' => 'bg-sky-100 text-sky-800 border-sky-200',
        'sedang_dikirim' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'pesanan_selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'dikembalikan' => 'bg-coral-100 text-coral-800 border-coral-200',
        default => 'bg-sand-100 text-sand-800 border-sand-200'
    };

    $statusLabel = match ($order->status) {
        'sedang_dikemas' => 'Sedang Dikemas',
        'menunggu_pengirim' => 'Menunggu Driver',
        'sedang_dikirim' => 'Sedang Dikirim Driver',
        'pesanan_selesai' => 'Pesanan Selesai',
        'dikembalikan' => 'Dikembalikan',
        default => $order->status
    };

    $firstItem = $order->items->first();
    $extraItemCount = $order->items->count() - 1;
@endphp

<div class="bg-white rounded-[20px] border border-sand-300 shadow-warm p-5 hover:border-teal-500/60 hover:shadow-warm-lg transition-all space-y-4 cursor-pointer group"
     onclick="if (!event.target.closest('a')) { window.location.href='{{ route('buyer.orders.show', $order->id) }}'; }">

    <!-- Order Card Header -->
    <div class="flex items-center justify-between border-b border-sand-150 pb-3 gap-2 flex-wrap">
        <!-- Store Info & Link -->
        @if($order->store)
            <a href="{{ route('stores.show', $order->store->id) }}" 
               class="flex items-center gap-3 group/store hover:opacity-80 transition-opacity relative z-10"
               onclick="event.stopPropagation();">
                <div class="w-8 h-8 rounded-lg overflow-hidden border border-sand-200 shrink-0 bg-teal-600 text-white flex items-center justify-center font-black text-xs shadow-xs">
                    @if($order->store->logo_url)
                        <img src="{{ $order->store->logo_url }}" alt="{{ $order->store->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($order->store->name, 0, 2)) }}
                    @endif
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider group-hover/store:text-teal-600 transition-colors flex items-center gap-1">
                            <span>{{ $order->store->name }}</span>
                            <svg class="w-3 h-3 text-sand-400 group-hover/store:text-teal-600 transition-transform group-hover/store:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                        </h3>
                        <span class="text-[10px] text-sand-400 font-mono">#{{ $order->order_number }}</span>
                    </div>
                    <p class="text-[10px] text-sand-500 font-medium mt-0.5">
                        Tanggal: {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                    </p>
                </div>
            </a>
        @else
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg overflow-hidden border border-sand-200 shrink-0 bg-teal-600 text-white flex items-center justify-center font-black text-xs">
                    SE
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-xs font-black text-navy-900 uppercase tracking-wider">Toko Seapedia</h3>
                        <span class="text-[10px] text-sand-400 font-mono">#{{ $order->order_number }}</span>
                    </div>
                    <p class="text-[10px] text-sand-500 font-medium mt-0.5">
                        Tanggal: {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                    </p>
                </div>
            </div>
        @endif

        <span class="px-2.5 py-1 text-[10px] font-black rounded-full border uppercase tracking-wider {{ $statusBadgeClass }}">
            {{ $statusLabel }}
        </span>
    </div>

    <!-- Item Snippet -->
    @if($firstItem)
        <div class="flex items-center gap-4 py-1">
            <div class="w-14 h-14 rounded-xl border border-sand-200 overflow-hidden shrink-0 bg-sand-100">
                @if($firstItem->product && $firstItem->product->image_src)
                    <img src="{{ $firstItem->product->image_src }}" alt="{{ $firstItem->product_name }}"
                        class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-sand-400 font-bold text-[10px]">NO IMG</div>
                @endif
            </div>

            <div class="flex-grow min-w-0">
                <h4 class="text-xs font-bold text-navy-900 truncate group-hover:text-teal-600 transition-colors">{{ $firstItem->product_name }}</h4>
                <p class="text-[11px] text-sand-500 font-medium mt-0.5">
                    {{ $firstItem->quantity }} barang x Rp {{ number_format($firstItem->product_price, 0, ',', '.') }}
                </p>
                @if($extraItemCount > 0)
                    <p class="text-[10px] font-bold text-teal-600 mt-1">
                        + {{ $extraItemCount }} produk lainnya
                    </p>
                @endif
            </div>
        </div>
    @endif

    <!-- Card Footer -->
    <div class="pt-3 border-t border-sand-150 flex items-center justify-between gap-3">
        <div>
            <span class="text-[10px] font-bold text-sand-400 uppercase tracking-widest block">Total Pesanan</span>
            <span class="text-sm font-black text-teal-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
        </div>

        <a href="{{ route('buyer.orders.show', $order->id) }}"
           class="btn btn-secondary btn-sm rounded-xl text-xs font-bold px-4 relative z-10"
           onclick="event.stopPropagation();">
            Detail Pesanan
        </a>
    </div>

</div>