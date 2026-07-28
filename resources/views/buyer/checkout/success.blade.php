@extends('layouts.app')

@section('title', 'Pesanan Berhasil - SEAPEDIA')

@section('content')
<div class="bg-sand-50/50 min-h-screen py-12">
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-[24px] border border-sand-300 p-8 text-center shadow-warm space-y-6">
            
            <!-- Success Icon -->
            <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto shadow-xs border border-emerald-100">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div>
                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest block mb-1">TRANSAKSI SUKSES</span>
                <h1 class="text-2xl font-black text-navy-900 tracking-tight">Pembayaran Pesanan Berhasil!</h1>
                <p class="text-xs text-sand-500 font-medium mt-1">
                    Terima kasih telah berbelanja di SEAPEDIA. Saldo Wallet Anda telah terpotong dan pesanan sedang diproses penjual.
                </p>
            </div>

            <!-- Order Info Summary Box -->
            <div class="bg-sand-50 rounded-2xl p-5 border border-sand-200 text-left space-y-3">
                <div class="flex items-center justify-between border-b border-sand-200 pb-2.5">
                    <span class="text-[10px] font-black text-sand-500 uppercase tracking-wider">Nomor Pesanan</span>
                    <span class="text-xs font-black text-navy-900 font-mono">{{ $order->order_number }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-sand-200 pb-2.5">
                    <span class="text-[10px] font-black text-sand-500 uppercase tracking-wider">Status Awal</span>
                    <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded-full uppercase">
                        {{ str_replace('_', ' ', $order->status) }}
                    </span>
                </div>
                <div class="flex items-center justify-between border-b border-sand-200 pb-2.5">
                    <span class="text-[10px] font-black text-sand-500 uppercase tracking-wider">Penjual / Toko</span>
                    <span class="text-xs font-bold text-navy-900 uppercase">{{ $order->store->name }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black text-sand-500 uppercase tracking-wider">Total Pembayaran</span>
                    <span class="text-sm font-black text-teal-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Buttons -->
            <div class="grid grid-cols-2 gap-3 pt-2">
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-md rounded-xl text-xs font-bold">
                    Lanjut Belanja
                </a>
                <a href="{{ route('home') }}" class="btn btn-primary btn-md rounded-xl text-xs font-bold">
                    Kembali ke Beranda
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
