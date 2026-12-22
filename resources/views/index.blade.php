<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Milk Tea & Coffee</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@1.89.0/dist/umd/lucide.js"></script>
    <style>
        body { background-color: #FFF9F5; }
    </style>
</head>
<body class="text-stone-800 font-sans min-h-screen flex flex-col justify-between">

    <!-- Header Navigation -->
    <header class="bg-white border-b border-orange-100/60 sticky top-0 z-40 px-6 lg:px-12 py-3.5 flex items-center justify-between shadow-sm">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-orange-500 text-white flex items-center justify-center font-bold shadow-md shadow-orange-500/20">
                <i data-lucide="cup-soda" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="font-bold text-stone-900 text-base leading-tight">Veloura Café</h1>
                <p class="text-[11px] text-stone-400 font-medium tracking-wide">Good Drinks · Better Mood</p>
            </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-600">
            <a href="{{ url('/') }}" class="text-orange-500 font-semibold">Home</a>
            <a href="{{ url('/#menu') }}" class="hover:text-orange-500 transition-colors">Menu</a>
            <a href="{{ route('about') }}" class="hover:text-orange-500 transition-colors">About Us</a>
            <a href="{{ route('store') }}" class="hover:text-orange-500 transition-colors">Store</a>
            <a href="{{ route('contact') }}" class="hover:text-orange-500 transition-colors">Contact</a>
        </nav>

        <!-- Search & Cart -->
        <div class="flex items-center gap-4">
            <form action="{{ url('/') }}" method="GET" class="relative hidden sm:block">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search for drinks..." class="pl-9 pr-4 py-1.5 bg-stone-100 text-stone-800 text-xs rounded-full outline-none focus:ring-2 focus:ring-orange-400 w-48 lg:w-60 border border-stone-200">
            </form>

            <a href="{{ route('cart.index') }}"
                class="relative p-2 rounded-full bg-stone-100 hover:bg-orange-100 text-stone-700 transition">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                <span class="absolute -top-1 -right-1 bg-orange-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center border-2 border-white">
                    {{ collect(session('cart', []))->sum('quantity') }}
                </span>
            </a>

            <a href="{{ auth()->check() ? route('account.index') : route('login') }}"
                class="p-2 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 transition">
                <i data-lucide="user" class="w-5 h-5"></i>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl w-full mx-auto px-6 lg:px-12 pt-8 flex-1">
        @php
            $categories = $categories ?? collect();
            $products = $products ?? collect();
            $selectedCategory = $selectedCategory ?? request('category');
            $searchQuery = $search ?? request('search', '');
        @endphp

        <!-- Hero Banner -->
        <section class="rounded-3xl bg-white border border-orange-100 p-6 sm:p-10 shadow-sm mb-10 flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-xl space-y-4">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-3.5 py-1 text-xs font-semibold text-orange-600 border border-orange-200/70">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    Freshly Brewed Daily
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-stone-900 tracking-tight leading-tight">
                    Crafted Milk Tea &amp; Coffee, <span class="text-orange-500">Made Your Way.</span>
                </h2>
                <p class="text-sm sm:text-base text-stone-500 leading-relaxed">
                    Customize your sweetness, ice level, and toppings from signature boba milk teas to rich iced coffees—with real-time ingredient freshness.
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="#menu" class="inline-flex items-center gap-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-6 py-2.5 shadow-md shadow-orange-500/20 transition">
                        Explore Menu
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    @if($searchQuery !== '' || !empty($selectedCategory))
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 text-sm font-medium px-4 py-2.5 transition">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            Reset Filters
                        </a>
                    @endif
                </div>
            </div>

            <div class="w-full lg:w-80 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-600 p-6 text-white shadow-lg shadow-orange-500/15">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs uppercase tracking-wider font-semibold text-orange-100">Customization</span>
                    <i data-lucide="sliders-horizontal" class="w-5 h-5 text-orange-100"></i>
                </div>
                <ul class="space-y-2.5 text-sm">
                    <li class="flex items-center justify-between border-b border-white/15 pb-2">
                        <span class="text-orange-100">Sugar Level</span>
                        <span class="font-semibold">0% · 50% · 70% · 100%</span>
                    </li>
                    <li class="flex items-center justify-between border-b border-white/15 pb-2">
                        <span class="text-orange-100">Ice Level</span>
                        <span class="font-semibold">No · Less · Normal</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="text-orange-100">Toppings</span>
                        <span class="font-semibold">Boba · Pudding · Foam</span>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Menu & Category Filter Section -->
        <section id="menu" class="space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl sm:text-2xl font-bold text-stone-900">Drink Menu</h3>
                    <p class="text-xs sm:text-sm text-stone-500">
                        @if($searchQuery !== '')
                            Showing results for "<span class="font-medium text-stone-700">{{ $searchQuery }}</span>"
                        @else
                            Select a category or customize any available drink
                        @endif
                    </p>
                </div>

                <!-- Category Pills -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ url('/') }}#menu"
                       class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ empty($selectedCategory) ? 'bg-orange-500 text-white shadow-sm' : 'bg-white text-stone-600 border border-stone-200 hover:border-orange-300 hover:text-orange-600' }}">
                        All Drinks
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ url('/?category=' . $category->id . ($searchQuery !== '' ? '&search=' . urlencode($searchQuery) : '')) }}#menu"
                           class="px-4 py-1.5 rounded-full text-xs sm:text-sm font-medium transition {{ (string) $selectedCategory === (string) $category->id ? 'bg-orange-500 text-white shadow-sm' : 'bg-white text-stone-600 border border-stone-200 hover:border-orange-300 hover:text-orange-600' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Products Grid -->
            @if($products->isEmpty())
                <div class="rounded-2xl bg-white border border-stone-200/80 p-12 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center mx-auto">
                        <i data-lucide="cup-soda" class="w-6 h-6"></i>
                    </div>
                    <h4 class="text-base font-semibold text-stone-800">No drinks available right now</h4>
                    <p class="text-sm text-stone-500 max-w-md mx-auto">
                        Try clearing your search or category filter, or seed sample drinks using <code class="bg-stone-100 px-1.5 py-0.5 rounded text-xs">sail artisan migrate --seed</code>.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        @php
                            $inStock = method_exists($product, 'hasEnoughStock')
                                ? $product->hasEnoughStock(1)
                                : (bool) ($product->is_available ?? true);
                            $price = (float) ($product->price ?? $product->base_price ?? 0);
                        @endphp

                        <article class="rounded-2xl bg-white border border-orange-100/80 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                            @if($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-48 object-cover rounded-xl mb-4"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-full h-48 bg-stone-100 rounded-xl mb-4 flex items-center justify-center">
                                    <i data-lucide="image" class="w-10 h-10 text-stone-300"></i>
                                </div>
                            @endif
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="rounded-full bg-orange-50 text-orange-600 text-xs font-semibold px-3 py-1">
                                        {{ $product->category?->name ?? 'Signature' }}
                                    </span>

                                    @if($inStock)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium px-2.5 py-0.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Available
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-red-50 text-red-700 text-xs font-medium px-2.5 py-0.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                            Out of Stock
                                        </span>
                                    @endif
                                </div>

                                <h4 class="text-lg font-bold text-stone-900">{{ $product->name }}</h4>

                                @if(!empty($product->description))
                                    <p class="mt-1.5 text-xs sm:text-sm text-stone-500 line-clamp-2">
                                        {{ $product->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-stone-100 flex items-center justify-between gap-3">
                                <span class="text-lg font-extrabold text-stone-900">
                                    ${{ number_format($price, 2) }}
                                </span>

                                @if($inStock)
                                    <button type="button"
                                            onclick="openCustomizeModal({{ $product->id }}, @js($product->name), '{{ number_format($price, 2) }}')"
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-semibold px-4 py-2 transition">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                        Customize
                                    </button>
                                @else
                                    <button type="button"
                                            disabled
                                            class="rounded-xl bg-stone-100 text-stone-400 text-xs sm:text-sm font-semibold px-4 py-2 cursor-not-allowed">
                                        Out of Stock
                                    </button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <!-- Drink Customization Modal -->
    <div id="customizeModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/50 p-4">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl border border-orange-100 space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-orange-500">Customize Drink</span>
                    <h4 id="modalDrinkTitle" class="text-xl font-bold text-stone-900 mt-0.5">Drink Name</h4>
                    <p id="modalDrinkPrice" class="text-sm font-semibold text-stone-500">$0.00</p>
                </div>
                <button type="button" onclick="closeCustomizeModal()" class="p-1.5 rounded-full text-stone-400 hover:bg-stone-100 hover:text-stone-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="customizeForm" action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="modalProductId" name="product_id">

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Sugar Level</label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach(['0%', '50%', '70%', '100%'] as $sugar)
                            <label class="cursor-pointer">
                                <input type="radio" name="sugar_level" value="{{ $sugar }}" class="peer sr-only" {{ $sugar === '70%' ? 'checked' : '' }}>
                                <span class="block text-center rounded-xl border border-stone-200 py-1.5 text-xs font-semibold text-stone-700 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-600">
                                    {{ $sugar }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Ice Level</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach(['No Ice', 'Less Ice', 'Normal'] as $ice)
                            <label class="cursor-pointer">
                                <input type="radio" name="ice_level" value="{{ $ice }}" class="peer sr-only" {{ $ice === 'Less Ice' ? 'checked' : '' }}>
                                <span class="block text-center rounded-xl border border-stone-200 py-1.5 text-xs font-semibold text-stone-700 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-600">
                                    {{ $ice }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="toppingsNote" class="block text-xs font-semibold text-stone-700 mb-1.5">Toppings / Notes</label>
                    <input type="text" id="toppingsNote" name="toppings_note" placeholder="e.g., Boba Pearls, Cheese Foam"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm text-stone-800 outline-none focus:ring-2 focus:ring-orange-400">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeCustomizeModal()"
                            class="rounded-xl px-4 py-2 text-sm font-medium text-stone-600 hover:bg-stone-100">
                        Cancel
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-5 py-2 shadow-sm transition">
                        Add to Order
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Dark Footer -->
    <footer class="bg-[#2A1E17] text-stone-400 text-xs mt-16 py-8 border-t border-stone-800">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <i data-lucide="cup-soda" class="w-5 h-5 text-orange-500"></i>
                <span class="text-stone-200 font-bold">Milk Tea & Coffee</span>
            </div>
            <div class="flex gap-6 font-medium">
                <a href="{{ url('/') }}" class="hover:text-white">Home</a>
                <a href="#menu" class="hover:text-white">Menu</a>
                <a href="#" class="hover:text-white">About Us</a>
                <a href="#" class="hover:text-white">Store</a>
                <a href="#" class="hover:text-white">Contact</a>
            </div>
            <p>&copy; {{ date('Y') }} Milk Tea & Coffee. All rights reserved.</p>
        </div>
    </footer>

    <!-- Initialize Lucide Icons & Modal Helpers -->
    <script>
        lucide.createIcons();

        function openCustomizeModal(id, name, price) {
            document.getElementById('modalProductId').value = id;
            document.getElementById('modalDrinkTitle').textContent = name;
            document.getElementById('modalDrinkPrice').textContent = '$' + price;
            const modal = document.getElementById('customizeModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCustomizeModal() {
            const modal = document.getElementById('customizeModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>