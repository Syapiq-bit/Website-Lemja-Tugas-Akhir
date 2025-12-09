@extends('masterLayout')

@section('title', 'Home')

@section('content')

{{-- Hero Section --}}
<div class="flex flex-col md:flex-row items-center justify-between mt-20 ml-10">

    <div class="md:w-1/2 ml-25">
        <h1 class="text-base font-poppins font-bold text-red-500 mb-1 ml-3"
            data-aos="fade-right" data-aos-duration="1500">
            Healthy Drink
        </h1>

        <h1 class="text-4xl font-poppins font-bold text-black mb-2"
            data-aos="fade-right" data-aos-delay="300" data-aos-duration="1300">
            A refreshing sip of <br> nature's goodness
        </h1>

        <p class="text-sm font-poppins font-semibold text-black mt-4 max-w-xl"
            data-aos="fade-right" data-aos-delay="500" data-aos-duration="1200">
            Enjoy the natural freshness in every sip of Lemja.
        </p>
        <a href="/about">

        <button class="px-5 py-3 bg-white text-black rounded-full 
        mt-4 hover:text-white font-Poppins font-semibold hover:bg-yellow-300 hover:scale-105 transiton-all duration-300 " data-aos="fade-right" data-aos-delay="600" data-aos-duration="1200">
            About Us
        </button>
        </a>
    </div>

    {{-- Banner --}}
    <div class="md:w-1/2 flex justify-center mt-10 md:mt-0" data-aos="fade-up" data-aos-delay="500" data-aos-duration="1200">
        <img src="{{ asset('logo/2b52b20813e73de7793e6ac3cf2b7c88.png') }}"
             class="w-[350px] md:w-[420px] h-auto">
    </div>

</div>

@endsection
