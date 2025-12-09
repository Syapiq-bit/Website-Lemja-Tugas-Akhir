@extends('masterLayout')

<body class="bg-yellow-200">
    {{-- NAVBAR --}}
    @include("partials.navbar")

    {{-- KONTEN HALAMAN --}}
    <div class="pt-32">
        @yield('konten')
    </div>
{{-- ABOUT --}}
<section class="mt-28 px-6 md:px-20" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1400">
    <div class="flex flex-col md:flex-row items-center bg-white shadow-xl rounded-3xl p-10 gap-10 border border-yellow-200">

        {{-- Foto --}}
        <img src="{{ asset('logo/personmakingtea.png') }}" 
             class="rounded-full w-64 h-64 object-cover shadow-md border-4 border-yellow-300">

        {{-- Teks --}}
        <div class="space-y-4">
            <h1 class="text-4xl font-bold text-yellow-500 font-poppins">
                About Us
            </h1>

            <p class="text-gray-700 text-lg leading-relaxed font-poppins max-w-xl">
                LEMJA adalah brand minuman herbal berbahan dasar lemon dan jahe yang 
                dibuat untuk memberikan kesegaran dan manfaat bagi tubuh. 
                Kami selalu mengutamakan kualitas bahan dan kebersihan dalam proses pembuatan, 
                sehingga menghasilkan minuman sehat dan nikmat untuk semua kalangan.
            </p>

            <button class="mt-4 px-6 py-3 bg-yellow-400 hover:bg-yellow-500 text-black font-semibold 
                           rounded-full shadow-md transition-all duration-300">
                Learn More
            </button>
        </div>

    </div>
</section>
{{-- VISI DAN MISI --}}
<section class="mt-28 px-6 md:px-20" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1400">
    <div class="flex flex-col bg-white shadow-xl rounded-3xl p-10 gap-10 border border-yellow-200">

        {{-- VISION --}}
        <div class="flex flex-col md:flex-row items-center gap-6">
            <img src="{{ asset('logo/vision.png') }}" class="w-28 h-28">
            <div class="space-y-3">
                <h1 class="text-yellow-500 text-3xl font-poppins font-bold">Vision</h1>
                <p class="text-gray-700">
                    Menjadi brand minuman herbal modern yang dipercaya masyarakat Indonesia, 
                    dengan menghadirkan kesegaran alami dari bahan-bahan berkualitas tinggi 
                    serta memberikan manfaat kesehatan pada setiap sajian.
                </p>
            </div>
        </div>

        {{-- MISSION --}}
        <div class="flex flex-col md:flex-row items-center gap-6">
            <img src="{{ asset('logo/mission.png') }}" class="w-28 h-28">
            <div class="space-y-3">
                <h1 class="text-yellow-500 text-3xl font-poppins font-bold">Mission</h1>
                <p class="text-gray-700">
                    Menghadirkan produk alami berkualitas, menjaga kebersihan proses produksi, 
                    memberikan pengalaman rasa yang menyegarkan, serta menyebarkan kebiasaan hidup sehat.
                </p>
            </div>
        </div>

    </div>
</section>


</body>
</html>
