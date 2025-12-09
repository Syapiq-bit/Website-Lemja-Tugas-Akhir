@extends('masterLayout')
@section('title', 'Produk Lemja - Teh Lemon Segar Alami')

@section('content')

{{-- Hero Section --}}
<section class="bg-gradient-to-br from-amber-50 to-yellow-100 py-16 -mt-20 mb-12">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-amber-900 mb-4">
            Pilih Teh Lemon Favoritmu
        </h1>
        <p class="text-xl text-amber-700 max-w-2xl mx-auto">
            Segar alami dari perasan lemon asli, tanpa pemanis buatan. Cocok untuk setiap hari!
        </p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 pb-20">

    {{-- Grid Produk --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8"
         x-data="{ showModal: false, selectedProduct: {} }">

        @forelse($products as $product)
        @php
$gambarFinal = [
    1 => asset('logo/products/lemja-original.png'),
    2 => asset('logo/products/lemja-madu.png'),
    3 => asset('logo/products/lemja-mint.png'),
    4 => asset('logo/products/lemja-original1.png'),
    5 => asset('logo/products/lemja-madu2.png'),
    6 => asset('logo/products/lemja-kayu.png'),
];

                $imageUrl = $gambarFinal[$product->id] ?? $gambarFinal[1];
            @endphp

            <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl overflow-hidden transition-all duration-500 
                        transform hover:-translate-y-3 border border-amber-100">

                @if($product->discount > 0)
                    <div class="absolute top-4 left-4 z-10 bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                        -{{ $product->discount }}%
                    </div>
                @endif

                @if($product->is_best_seller ?? false)
                    <div class="absolute top-4 right-4 z-10 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-4 py-1.5 rounded-full text-xs font-bold shadow-lg animate-pulse">
                        Best Seller
                    </div>
                @elseif($product->is_new ?? false)
                    <div class="absolute top-4 right-4 z-10 bg-emerald-500 text-white px-4 py-1.5 rounded-full text-xs font-bold">
                        Baru!
                    </div>
                @endif

                <div class="relative overflow-hidden bg-gradient-to-b from-amber-50 to-white">
                    <img src="{{ $imageUrl }}"
                         alt="{{ $product->name }}"
                         loading="lazy"
                         class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500"
                         onerror="this.src='https://cdn.pixabay.com/photo/2016/11/29/05/14/tea-1868802_640.jpg';">
                </div>

                <div class="p-6 space-y-4">
                    <h3 class="text-2xl font-bold text-gray-800 group-hover:text-amber-700 transition">
                        {{ $product->name }}
                    </h3>
                    <p class="text-gray-600 line-clamp-2 leading-relaxed">
                        {{ Str::limit($product->description ?? 'Teh lemon segar alami, tanpa pemanis buatan.', 100) }}
                    </p>

                    <div class="flex items-center justify-between">
                        <div>
                            @if($product->discount > 0)
                                @php $hargaDiskon = 5000 - (5000 * $product->discount / 100); @endphp
                                <span class="text-3xl font-bold text-amber-600">Rp {{ number_format($hargaDiskon) }}</span>
                                <span class="text-sm text-gray-500 line-through ml-2">Rp 5.000</span>
                            @else
                                <span class="text-3xl font-bold text-amber-600">Rp 5.000</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= 4 ? 'text-amber-400' : 'text-gray-300' }} fill-current" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button @click="
                            selectedProduct = {
                                id: {{ $product->id }},
                                name: '{{ addslashes($product->name) }}',
                                image: '{{ $imageUrl }}',
                                discount: {{ $product->discount ?? 0 }},
                                description: `{!! addslashes(nl2br(e($product->description ?? 'Teh lemon segar alami, tanpa pemanis buatan, 100% perasan lemon asli.'))) !!}`,
                                stock: {{ $product->stock ?? 99 }}
                            };
                            showModal = true;
                        "
                            class="flex-1 bg-amber-100 text-amber-700 font-bold py-3 rounded-xl hover:bg-amber-200 transition">
                            Lihat Detail
                        </button>

                        <form action="{{ route('cart.store') }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit"
                                class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 
                                       text-white font-bold py-3 rounded-xl flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0v6a1 1 0 001 1h10a1 1 0 001-1v-6m-9 0h6"/>
                                </svg>
                                Tambah
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20">
                <p class="text-2xl text-gray-600">Ups! Produk tidak ditemukan</p>
            </div>
        @endforelse

        {{-- Modal Detail --}}
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             @keydown.escape.window="showModal = false">
            <div @click.away="showModal = false" x-transition class="bg-white rounded-3xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="flex flex-col md:flex-row">
                    <div class="md:w-1/2 p-8 bg-gradient-to-br from-amber-50 to-yellow-50">
                        <img :src="selectedProduct.image" alt="Produk" 
                             loading="lazy"
                             class="w-full h-96 object-cover rounded-2xl shadow-xl border-4 border-white/50"
                             onerror="this.src='https://cdn.pixabay.com/photo/2016/11/29/05/14/tea-1868802_640.jpg';">
                    </div>
                    <div class="md:w-1/2 p-8 space-y-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-3xl font-bold text-gray-800" x-text="selectedProduct.name"></h2>
                                <p class="text-amber-600 text-sm mt-1">Stok: <span x-text="selectedProduct.stock"></span> pcs</p>
                            </div>
                            <button @click="showModal = false" class="text-gray-500 hover:text-gray-700">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div x-html="selectedProduct.description"></div>

                        <div class="text-4xl font-bold text-amber-600">
                            Rp <span x-text="selectedProduct.discount > 0 ? (5000 - (5000 * selectedProduct.discount / 100)).toLocaleString('id-ID') : '5.000'"></span>
                            <span x-show="selectedProduct.discount > 0" class="text-lg text-gray-500 line-through ml-3">Rp 5.000</span>
                        </div>

                        <form action="{{ route('cart.store') }}" method="POST" class="mt-8">
                            @csrf
                            <input type="hidden" name="product_id" :value="selectedProduct.id">
                            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold py-4 rounded-xl text-lg">
                                + Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(method_exists($products, 'links'))
        <div class="mt-16 flex justify-center">
            {{ $products->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    @endif
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
