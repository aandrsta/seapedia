@extends('layouts.app')

@section('title', 'Riwayat Pesanan - SEAPEDIA')

@section('content')
<div class="bg-sand-50/50 py-10 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <x-back-button :href="route('products.index')" label="Ke Katalog Produk" />
            
        </div>

        <div class="mb-8">
            <h1 class="text-3xl font-black text-navy-900 tracking-tight">Riwayat Pesanan Saya</h1>
        </div>

        <x-alert />

        <!-- Status Filter Tabs -->
        <div class="bg-white rounded-2xl border border-sand-300 shadow-sm p-1.5 mb-8 flex items-center gap-1 overflow-x-auto scrollbar-none">
            <a href="{{ route('buyer.orders.index') }}" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ !$status ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100' }}">
                <span>Semua Pesanan</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full {{ !$status ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800' }}">{{ $counts['all'] }}</span>
            </a>
            
            <a href="{{ route('buyer.orders.index', ['status' => 'sedang_dikemas']) }}" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ $status === 'sedang_dikemas' ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100' }}">
                <span>Sedang Dikemas</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full {{ $status === 'sedang_dikemas' ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800' }}">{{ $counts['sedang_dikemas'] }}</span>
            </a>

            <a href="{{ route('buyer.orders.index', ['status' => 'menunggu_pengirim']) }}" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ $status === 'menunggu_pengirim' ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100' }}">
                <span>Menunggu Driver</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full {{ $status === 'menunggu_pengirim' ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800' }}">{{ $counts['menunggu_pengirim'] }}</span>
            </a>

            <a href="{{ route('buyer.orders.index', ['status' => 'sedang_dikirim']) }}" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ $status === 'sedang_dikirim' ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100' }}">
                <span>Sedang Dikirim</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full {{ $status === 'sedang_dikirim' ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800' }}">{{ $counts['sedang_dikirim'] }}</span>
            </a>

            <a href="{{ route('buyer.orders.index', ['status' => 'pesanan_selesai']) }}" 
               class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all whitespace-nowrap flex items-center gap-1.5 {{ $status === 'pesanan_selesai' ? 'bg-teal-600 text-white shadow-xs' : 'text-navy-800 hover:bg-sand-100' }}">
                <span>Selesai</span>
                <span class="px-2 py-0.5 text-[10px] rounded-full {{ $status === 'pesanan_selesai' ? 'bg-white/20 text-white' : 'bg-sand-200 text-navy-800' }}">{{ $counts['pesanan_selesai'] }}</span>
            </a>
        </div>

        @if($orders->isEmpty())
            <!-- Empty State -->
            <div class="bg-white rounded-[24px] border border-sand-300 p-12 text-center shadow-warm max-w-lg mx-auto my-8">
                <div class="w-16 h-16 bg-sand-100 rounded-full flex items-center justify-center mx-auto mb-4 text-sand-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
                <h3 class="text-base font-black text-navy-900">Belum Ada Pesanan</h3>
                <p class="text-xs text-sand-500 font-medium mt-1 mb-6">Anda belum memiliki riwayat pesanan dengan status ini.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-md rounded-xl text-xs font-bold px-5 inline-flex items-center gap-2">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                    <x-order-card :order="$order" />
                @endforeach

                <!-- Pagination -->
                <div class="pt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
