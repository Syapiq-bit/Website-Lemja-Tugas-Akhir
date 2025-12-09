@extends('masterLayout')

@section('title', 'Hubungi Kami - Lemja')

@section('content')
<section class="py-20 bg-gradient-to-br from-amber-50 to-yellow-100 min-h-screen">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-amber-900 mb-6">Hubungi Kami</h1>
        <p class="text-xl md:text-2xl text-amber-700 mb-12 leading-relaxed">
            Ada pertanyaan, kritik, saran, atau mau jadi reseller Lemja?<br>
            Langsung chat WA aja ya, kami balas cepat!
        </p>
        
        <div class="space-y-8 max-w-2xl mx-auto">
            <a href="https://wa.me/6281234567890?text=Halo%20Lemja%2C%20saya%20mau%20tanya%20tentang..."
               target="_blank"
               class="block w-full bg-green-600 hover:bg-green-700 text-white font-bold text-2xl py-7 px-12 rounded-3xl shadow-2xl transform hover:scale-105 transition-all duration-300 flex items-center justify-center gap-5 mx-auto">
                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.952.975-3.561-.229-.363a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.893 6.994c-.003 5.45-4.437 9.884-9.868 9.884m8.744-18.669c-2.334-2.335-5.436-3.623-8.738-3.623-6.813 0-12.356 5.543-12.356 12.356 0 2.177.566 4.307 1.643 6.172L0 24l6.297-1.652c1.805 1.011 3.837 1.547 5.883 1.547 6.813 0 12.356-5.543 12.356-12.356 0-3.301-1.288-6.404-3.63-8.738"/>
                </svg>
                Chat WhatsApp Sekarang
            </a>

            <div class="bg-white rounded-2xl shadow-xl p-8 mt-12">
                <p class="text-gray-700 text-lg">Atau kirim email ke:</p>
                <p class="text-3xl font-bold text-amber-800 mt-3">hello@lemja.id</p>
                <p class="text-gray-600 mt-6">Jam operasional:<br><strong>Senin – Minggu, 08:00 – 22:00 WIB</strong></p>
            </div>
        </div>
    </div>
</section>
@endsection