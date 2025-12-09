@extends('masterLayout')
@section('title', 'Produk Lemja')
@section('content')

<div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-50 py-12 px-4">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-amber-900 mb-4">
                Daftar Produk Lemja
            </h1>
            <p class="text-lg text-amber-700 max-w-2xl mx-auto">
                Nikmati kehangatan dan kesegaran teh herbal alami, dibuat dari bahan pilihan terbaik.
            </p>
        </div>

        <!-- Produk Grid -->
        @if($products->count() == 0)
            <div class="text-center py-20">
                <p class="text-xl text-gray-600">Belum ada produk tersedia saat ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($products as $product)
                    <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden transform transition-all duration-300 hover:-translate-y-3 hover:shadow-2xl">
                        
                        <!-- Badge Promo (opsional nanti) -->
                        <!-- <span class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold z-10">Best Seller</span> -->

                        <!-- Gambar Produk -->
                        <div class="relative overflow-hidden bg-gradient-to-b from-amber-100 to-amber-50">
                            <img src="https://placehold.co/600x600/FFF8E1/8B4513?text={{ urlencode(Str::limit($product->name, 20)) }}&font=roboto" 
                                 class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110"
                                 alt="{{ $product->name }}">
                            <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                        </div>

                        <!-- Konten Card -->
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-amber-900 mb-2">
                                {{ $product->name }}
                            </h3>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                {{ Str::limit($product->description, 100) }}
                            </p>

                            <!-- Harga -->
                            <!-- Harga -->
<div class="mb-5">
    <span class="text-3xl font-bold text-amber-800">
        Rp 5.000
    </span>
    <span class="text-sm text-gray-500 line-through ml-2">
        Rp {{ number_format($product->price) }}
    </span>
</div>
                            <!-- Harga -->
 
                            <!-- Tombol Tambah ke Keranjang -->
                            <form action="{{ route('cart.store') }}" method="POST" class="mt-auto">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-amber-600 to-orange-600 text-white font-semibold py-3 px-6 rounded-xl 
                                               hover:from-amber-700 hover:to-orange-700 transform transition-all duration-200 
                                               hover:shadow-lg flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Pagination (jika nanti pakai paginate) -->
        <!-- <div class="mt-12 flex justify-center">
           
        </div> -->

    </div>
</div>

@endsection