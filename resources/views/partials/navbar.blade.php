<nav class="fixed top-4 left-1/2 -translate-x-1/2 z-50
            w-[90%] max-w-6xl
            bg-white/80 backdrop-blur-xl
            rounded-full shadow-lg px-8 py-3">

    <div class="flex items-center justify-between">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/cokubi.png') }}"
                 class="w-8 h-8 rounded-full"
                 alt="Cokubi">
            <span class="font-bold text-pink-600 text-lg">
                Cokubi
            </span>
        </a>

        <!-- MENU -->
        <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-700">

            <!-- BERANDA -->
            <a href="{{ route('home') }}"
               class="relative {{ request()->routeIs('home') ? 'text-pink-600 font-semibold' : 'hover:text-pink-500' }}">
                Beranda
                @if(request()->routeIs('home'))
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-pink-500 rounded-full"></span>
                @endif
            </a>

            <!-- MENU -->
            <a href="{{ route('menu') }}"
               class="relative {{ request()->routeIs('menu') ? 'text-pink-600 font-semibold' : 'hover:text-pink-500' }}">
                Menu
                @if(request()->routeIs('menu'))
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-pink-500 rounded-full"></span>
                @endif
            </a>

            <!-- KONTAK -->
            <a href="{{ route('kontak') }}"
               class="relative {{ request()->routeIs('kontak') ? 'text-pink-600 font-semibold' : 'hover:text-pink-500' }}">
                Kontak
                @if(request()->routeIs('kontak'))
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-pink-500 rounded-full"></span>
                @endif
                
            </a>
        </div>

        <!-- AUTH BUTTON -->
        @guest
            <a href="{{ route('login') }}"
               class="px-5 py-2 rounded-full
                      bg-gradient-to-r from-pink-500 to-fuchsia-500
                      text-white text-sm font-semibold
                      shadow-md hover:opacity-90 transition">
                Login
            </a>
        @else
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="px-5 py-2 rounded-full
                               bg-pink-100 text-pink-600
                               text-sm font-semibold
                               hover:bg-pink-200 transition">
                    Logout
                </button>
            </form>
        @endguest

    </div>
</nav>
