@extends('masterLayout')
@section('title', 'Keranjang Belanja - Lemja')

@section('content')
<div class="min-h-screen bg-amber-50 pt-20 pb-32 px-4">
    <div class="max-w-5xl mx-auto">

        <h1 class="text-center text-4xl md:text-5xl font-bold text-amber-900 mb-12 mt-10">
            Keranjang Belanja
        </h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-8 text-center font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('cart') && count(session('cart')) > 0)
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <div class="p-6 space-y-6">
                    @foreach(session('cart') as $id => $item)
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-6 py-6 border-b last:border-0">
                            
                            <!-- Gambar + Nama -->
                            <div class="flex items-center gap-5 flex-1">
                                <img src="{{ $item['photo'] }}" alt="{{ $item['name'] }}"
                                     class="w-24 h-24 object-cover rounded-2xl shadow-md border-2 border-amber-100">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">{{ $item['name'] }}</h3>
                                    <p class="text-amber-700 font-bold text-2xl mt-1">Rp 5.000</p>
                                </div>
                            </div>

                            <!-- Quantity & Hapus -->
                            <div class="flex items-center gap-8">

                                <!-- Update Quantity -->
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button" onclick="let input = this.nextElementSibling; input.value = Math.max(1, input.value-1); input.form.submit();"
                                            class="w-12 h-12 bg-gray-200 hover:bg-gray-300 rounded-xl text-2xl font-bold">-</button>
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                           class="w-20 text-center text-lg font-bold border-2 border-amber-300 rounded-xl py-2" readonly>
                                    <button type="button" onclick="let input = this.previousElementSibling; input.value = parseInt(input.value)+1; input.form.submit();"
                                            class="w-12 h-12 bg-gray-200 hover:bg-gray-300 rounded-xl text-2xl font-bold">+</button>
                                </form>

                                <!-- Hapus Item -->
                                <form action="{{ route('cart.destroy', $id) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus {{ addslashes($item['name']) }} dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-bold flex items-center gap-2">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Total + Checkout -->
                <div class="bg-gradient-to-r from-amber-50 to-yellow-50 p-8 border-t-4 border-amber-600">
                    <div class="flex justify-between items-center mb-8">
                        <span class="text-3xl font-bold text-amber-900">Total Bayar</span>
                        <span class="text-4xl font-bold text-amber-700">
                            Rp {{ number_format(collect(session('cart'))->sum(fn($i) => $i['quantity'] * 5000)) }}
                        </span>
                    </div>

                    <!-- Checkout Langsung Pakai CartController -->
                    <form action="{{ route('cart.checkout') }}" method="POST" class="text-center">
                        @csrf
                        <button type="submit"
                                class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 
                                       text-white font-bold text-2xl px-16 py-6 rounded-2xl shadow-2xl transform hover:scale-105 transition duration-300">
                            Checkout Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-6">
                        <a href="{{ route('product.index') }}" class="text-amber-800 hover:text-amber-900 underline font-medium">
                            ← Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>

        @else
            <!-- Keranjang Kosong -->
            <div class="text-center py-20 bg-white rounded-3xl shadow-2xl">
                <svg class="w-32 h-32 mx-auto text-gray-300 mb-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0v6a1 1 0 001 1h10a1 1 0 001-1v-6m-9 0h6"/>
                </svg>
                <p class="text-3xl font-bold text-gray-600 mb-6">Keranjang kosong</p>
                <a href="{{ route('product.index') }}"
                   class="inline-block bg-amber-600 hover:bg-amber-700 text-white font-bold text-xl px-12 py-5 rounded-2xl shadow-lg">
                    Mulai Belanja Sekarang
                </a>
            </div>
        @endif
    </div>
</div>
@endsection