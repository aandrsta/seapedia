@extends('layouts.dashboard')

@section('title', 'Kelola Produk - SEAPEDIA')
@section('page_title', 'Daftar Produk Jualan')

@section('content')
    <div class="space-y-6 animate-cinematic">
        <!-- Top Summary Banner -->
        <div
            class="card p-6 bg-white border border-sand-300 shadow-warm rounded-[20px] flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-black text-navy-900 tracking-tight">Manajemen Produk Toko</h2>
                    <p class="text-xs text-sand-500 font-medium">Tambahkan produk </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
               <a href="{{ route('seller.products.create') }}"
                    class="btn btn-primary btn-md rounded-xl text-xs font-black tracking-wider px-5 inline-flex items-center gap-1.5 self-start sm:self-center shadow-md">
                    <span>+ TAMBAH PRODUK BARU</span>
                </a>
            </div>
        </div>

        <div class="card p-6 sm:p-8 bg-white border border-sand-300 shadow-warm rounded-[24px] space-y-6 animate-cinematic">
            <!-- Products Table / List -->
            @if($products->isEmpty())
                <div class="text-center py-16 text-sand-500 italic">
                    Belum ada produk jualan yang diunggah. Silakan klik tombol di atas untuk menambahkan produk pertama Anda.
                </div>
            @else
                <x-table>
                    <x-slot:thead>
                        <th class="px-5 py-3.5 text-xs font-semibold text-sand-600 uppercase tracking-wider text-left">Info
                            Produk</th>
                        <th class="px-5 py-3.5 text-xs font-semibold text-sand-600 uppercase tracking-wider text-left">Harga
                        </th>
                        <th class="px-5 py-3.5 text-xs font-semibold text-sand-600 uppercase tracking-wider text-left">Stok</th>
                        <th class="px-5 py-3.5 text-xs font-semibold text-sand-600 uppercase tracking-wider text-center">Aksi
                        </th>
                    </x-slot:thead>
                    <x-slot:tbody>
                        @foreach($products as $product)
                            <tr class="hover:bg-sand-50/40 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($product->image_src)
                                            <img src="{{ $product->image_src }}" alt="{{ $product->name }}"
                                                class="w-11 h-11 object-cover rounded-lg border border-sand-200 shrink-0">
                                        @else
                                            <div
                                                class="w-11 h-11 rounded-lg bg-sand-100 border border-sand-200 flex items-center justify-center text-xs font-bold text-sand-600 uppercase shrink-0">
                                                {{ substr($product->name, 0, 2) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-navy-900 leading-tight truncate">
                                                {{ $product->name }}
                                            </p>
                                            <p class="text-xs text-sand-500 line-clamp-1 mt-0.5">
                                                {{ $product->description ?? 'Tidak ada deskripsi.' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-sm font-semibold text-navy-900 whitespace-nowrap">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 text-sm whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $product->stock === 0 ? 'bg-coral-50 text-coral-600 border border-coral-200/60' : 'text-navy-800' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('products.show', $product->id) }}" target="_blank"
                                            class="btn btn-primary btn-sm text-xs px-2.5 text-white hover:text-navy-800"
                                            title="Lihat di Katalog">
                                            Lihat
                                        </a>
                                        <a href="{{ route('seller.products.edit', $product->id) }}"
                                            class="btn btn-secondary btn-sm text-xs px-2.5">
                                            Edit
                                        </a>

                                        <form action="{{ route('seller.products.destroy', $product->id) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-ghost btn-sm text-coral-500 hover:bg-coral-50 text-xs px-2.5">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-slot:tbody>
                </x-table>
            @endif

          
        </div>
    </div>
@endsection