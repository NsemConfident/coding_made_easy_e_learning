<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://kit.fontawesome.com/2c8a7fee58.js" crossorigin="anonymous"></script>
    <title>@yield('title')</title>
    {{-- add tailwind to track this file --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-2">
    <div class="container mx-auto max-w-full">
        {{-- Nav goes here --}}
        <nav class="bg-white top-0 py-6 text-black">
            <div class="flex items-center justify-between mx-auto max-w-7xl">
                <div class="text-3xl">CODING MADE EASY</div>
                <div class="flex items-center gap-4 font-semibold">
                    <ul class="hover:text-primary border-primary">
                        <li>
                            <a href="{{ route('home') }}" class=" pb-2 border-b-2 {{ request()->routeIs('home') ? 'border-b-primary' : 'hover:border-b-primary' }}">Home</a>
                        </li>
                    </ul>
                    <ul class="hover:text-primary border-primary">
                        <li>
                            <a href="{{ route('courses') }}" class=" pb-2 border-b-2 {{ request()->routeIs('courses') ? 'border-b-primary' : 'hover:border-b-primary' }}">Courses</a>
                        </li>
                    </ul>
                    <ul class="hover:text-primary border-primary">
                        <li>
                            <a href="{{ route('about-us') }}" class=" pb-2 border-b-2 {{ request()->routeIs('about-us') ? 'border-b-primary' : 'hover:border-b-primary' }}">About Us</a>
                        </li>
                    </ul>
                    <ul class="hover:text-primary border-primary">
                        <li>
                            <a href="{{ route('contact-us') }}" class=" pb-2 border-b-2 {{ request()->routeIs('contact-us') ? 'border-b-primary' : 'hover:border-b-primary' }}">Contact Us</a>
                        </li>
                    </ul>
                </div>
                <div class="flex items-center gap-4 font-semibold">
                    <a href="{{ route('register') }}" class="border py-3 px-4 border-primary rounded-md hover:bg-primary hover:text-white">Sign Up</a>
                    <a href="{{ route('login') }}" class="hover:border border-primary rounded-md py-3 px-4 hover:text-primary">Login</a>
                </div>
            </div>
        </nav>
        {{-- Nav ends here --}}
        {{-- Main section starts here --}}
        <div>
            @yield('content')
        </div>
        {{-- Main section ends her --}}
        {{-- Footer section starts her --}}
        <div>

        </div>
        {{-- Footer section ends her --}}
    </div>
</body>

</html>