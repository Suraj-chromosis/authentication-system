<!-- Navbar -->
<nav class="bg-gray-900 text-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Brand / Title -->
            <a href="{{ url('/') }}" class="text-xl font-bold hover:text-gray-300">Clothing Store</a>

            <!-- Navbar links -->
            <div class="hidden md:flex space-x-4 items-center">
                <!-- Links for guests -->
                @guest
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded hover:bg-gray-700">Login</a>
                    <a href="{{ route('signup') }}" class="px-3 py-2 rounded hover:bg-gray-700">Signup</a>
                @endguest

                <!-- Links for authenticated users -->
                @auth
                    <a href="{{ route('products.create') }}" class="px-3 py-2 rounded hover:bg-gray-700">Create</a>
                    <a href="{{ route('products.index') }}" class="px-3 py-2 rounded hover:bg-gray-700">Display</a>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded hover:bg-gray-700">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-button" class="text-gray-300 hover:text-white focus:outline-none focus:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden px-2 pt-2 pb-3 space-y-1">
        @guest
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Login</a>
            <a href="{{ route('signup') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Signup</a>
        @endguest

        @auth
            <a href="{{ route('products.create') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Create</a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Display</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-gray-700">
                    Logout
                </button>
            </form>
        @endauth
    </div>

    <script>
        // Toggle mobile menu
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        menuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</nav>
