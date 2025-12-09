<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title', 'Lemja Company')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="bg-yellow-200">
    @include("partials.navbar")



{{-- MAIN CONTENT --}}
<div class="pt-32"> 
    @yield('content')
</div>

<script>
    document.getElementById("menuBtn").onclick = function () {
        document.getElementById("mobileMenu").classList.toggle("hidden");
    };
</script>

</body>
</html>
