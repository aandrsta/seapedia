@props([
    'product',
    'index' => 0,
    'bgCard' => false,
    'hideStore' => false,
    'discountPercent' => null,
])

<a href="{{ route('products.show', $product->id) }}" class="group block animate-cinematic h-full" style="animation-delay: {{ 100 + ($index * 50) }}ms;">
    <div class="flex flex-col h-full {{ $bgCard ? 'bg-white p-3.5 rounded-[16px] border border-sand-200 shadow-sm hover:shadow-warm transition-all duration-300' : '' }}">
        
        <!-- Thumbnail Container (1:1 aspect-square) -->
        <div class="relative aspect-square w-full rounded-[12px] bg-sand-200 overflow-hidden mb-3 border border-sand-300/40 group-hover:shadow-warm-lg transition-all duration-300">
            @if($product->image_src)
                <img src="{{ $product->image_src }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-103"
                     loading="lazy">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-sand-100 to-sand-200">
                    <svg class="w-12 h-12 text-sand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            @endif

            <!-- Discount Badge (e.g. Flash Sale) -->
            @if($discountPercent)
                <div class="absolute top-2 left-2">
                    <span class="bg-coral-500 text-white text-[8px] font-black tracking-wider uppercase px-1.5 py-0.5 rounded-[3px] shadow-sm">
                        {{ $discountPercent }}% OFF
                    </span>
                </div>
            @endif

            <!-- Stock Status Tag -->
            @if($product->stock <= 5 && $product->stock > 0)
                <div class="absolute bottom-2 left-2 bg-coral-500 text-white text-[8px] font-black uppercase tracking-wider px-1.5 py-0.5 rounded-[3px] shadow-sm">
                    Sisa {{ $product->stock }}
                </div>
            @elseif($product->stock == 0)
                <div class="absolute inset-0 bg-navy-900/60 flex items-center justify-center">
                    <span class="bg-navy-900 text-white text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-[4px] border border-sand-600">HABIS</span>
                </div>
            @endif
        </div>

        <!-- Details -->
        <div class="text-left flex flex-col flex-grow">
            <!-- Title -->
            <h3 class="text-xs font-bold text-navy-800 leading-snug mb-1.5 group-hover:text-teal-700 transition-colors line-clamp-2">
                {{ $product->name }}
            </h3>

            <!-- Rating & Terjual -->
            <div class="flex items-center gap-1.5 mb-2 bg-sand-100/60 px-2 py-1 rounded-[6px] w-fit">
                <svg class="w-3.5 h-3.5 text-amber-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span class="text-xs font-extrabold text-navy-900">{{ number_format($product->rating ?: 5.0, 1) }}</span>
                <span class="text-xs text-sand-400">|</span>
                <span class="text-[11px] text-sand-600 font-semibold">{{ number_format($product->sold_count ?: 0) }} terjual</span>
            </div>

            <!-- Spacer -->
            <div class="flex-grow"></div>

            <!-- Price & Store -->
            <div class="mt-2">
                @if($discountPercent)
                    @php
                        $discountedPrice = $product->price * (1 - $discountPercent / 100);
                    @endphp
                    <div class="flex flex-col mb-1.5">
                        <span class="text-[10px] text-sand-400 line-through leading-none">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="text-xs font-black text-coral-500 mt-1 leading-none">Rp {{ number_format($discountedPrice, 0, ',', '.') }}</span>
                    </div>
                @else
                    <p class="text-xs font-black text-coral-500 mb-1.5">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                @endif

                <!-- Store with Sliding Hover (Hidden if hideStore is true, e.g. on Store Detail Page) -->
                @if(!$hideStore && $product->store)
                    <div class="relative h-4 overflow-hidden text-[9px] text-sand-500 font-bold uppercase tracking-widest">
                        <div class="absolute inset-0 transition-transform duration-300 transform group-hover:-translate-y-full flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-teal-600 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19.5 7.5h-15l-1.5 4.5v1.5a1.5 1.5 0 0 0 1.5 1.5h.75a2.25 2.25 0 0 0 4.5 0h4.5a2.25 2.25 0 0 0 4.5 0h.75a1.5 1.5 0 0 0 1.5-1.5V12l-1.5-4.5zM4.5 18h15v1.5a.75.75 0 0 1-.75.75H5.25a.75.75 0 0 1-.75-.75V18zM3 6l1.5-2.25A.75.75 0 0 1 5.12 3.5h13.76a.75.75 0 0 1 .62.35L21 6H3z"/>
                            </svg>
                            <span class="truncate text-navy-900 font-extrabold">{{ $product->store->name }}</span>
                        </div>
                        <div class="absolute inset-0 transition-transform duration-300 transform translate-y-full group-hover:translate-y-0 text-teal-600 flex items-center gap-0.5">
                            <svg class="w-2.5 h-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="truncate">{{ $product->store->location }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</a>
