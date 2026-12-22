
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Milk Tea & Coffee')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #FFF9F5;
        }
    </style>

    @stack('styles')
</head>

<body class="text-stone-800 font-sans min-h-screen flex flex-col">

    
    <!-- Header Navigation -->
    <header class="bg-white border-b border-orange-100/60 sticky top-0 z-40 px-6 lg:px-12 py-3.5 flex items-center justify-between shadow-sm">

        <!-- Logo -->
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-orange-500 text-white flex items-center justify-center font-bold shadow-md shadow-orange-500/20">
                <i data-lucide="cup-soda" class="w-6 h-6"></i>
            </div>

            <div>
                <h1 class="font-bold text-stone-900 text-base leading-tight">
                    Veloura Café
                </h1>
                <p class="text-[11px] text-stone-400 font-medium tracking-wide">
                    Good Drinks · Better Mood
                </p>
            </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-600">

            <a href="{{ url('/') }}"
            class="hover:text-orange-500 transition-colors">
                Home
            </a>

            <a href="{{ url('/#menu') }}"
            class="hover:text-orange-500 transition-colors">
                Menu
            </a>

            <a href="{{ route('about') }}"
            class="hover:text-orange-500 transition-colors">
                About Us
            </a>

            <a href="{{ route('store') }}"
            class="hover:text-orange-500 transition-colors">
                Store
            </a>

            <a href="{{ route('contact') }}"
            class="hover:text-orange-500 transition-colors">
                Contact
            </a>

        </nav>

        <!-- Search, Cart and Account -->
        <div class="flex items-center gap-4">

            <!-- Search -->
            <form action="{{ url('/') }}" method="GET"
                class="relative hidden sm:block">

                <i data-lucide="search"
                class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400"></i>

                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search for drinks..."
                    class="pl-9 pr-4 py-1.5 bg-stone-100 text-stone-800 text-xs rounded-full outline-none focus:ring-2 focus:ring-orange-400 w-48 lg:w-60 border border-stone-200">
            </form>

            <!-- Cart -->
            <a href="{{ route('cart.index') }}"
            class="relative p-2 rounded-full bg-stone-100 hover:bg-orange-100 text-stone-700 transition">

                <i data-lucide="shopping-bag" class="w-5 h-5"></i>

                <span class="absolute -top-1 -right-1 bg-orange-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center border-2 border-white">
                    {{ collect(session('cart', []))->sum('quantity') }}
                </span>
            </a>

            <!-- Account -->
            <a href="{{ auth()->check() ? route('account.index') : route('login') }}"
            class="p-2 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 transition">

                <i data-lucide="user" class="w-5 h-5"></i>
            </a>

        </div>

    </header>


    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-orange-100 mt-10 py-6 text-center">
        <p class="text-sm text-stone-500">
            © {{ date('Y') }} Milk Tea & Coffee. All rights reserved.
        </p>
        <p class="text-xs text-stone-400 mt-1">
            Good Drinks · Better Mood
        </p>
    </footer>

    <script>
        lucide.createIcons();
    </script>

    @stack('scripts')

</body>
</html>
