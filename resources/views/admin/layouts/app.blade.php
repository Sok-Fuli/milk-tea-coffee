
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel') | Milk Tea & Coffee</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 min-h-screen">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-stone-900 text-white p-6 hidden md:flex md:flex-col shrink-0">

        <h1 class="text-xl font-bold mb-10">
            🧋 Milk Tea Shop
        </h1>

        <nav class="space-y-3 flex-1">

            <a href="{{ route('admin.dashboard') }}"
               class="block p-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500' : 'hover:bg-stone-700' }}">
                Dashboard
            </a>

            <a href="{{ route('home') }}"
               class="block p-3 rounded-lg hover:bg-stone-700">
                View Store
            </a>

            <div class="border-t border-stone-700 my-4"></div>

            <a href="{{ route('admin.products.index') }}"
               class="block p-3 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-orange-500' : 'hover:bg-stone-700' }}">
                Products
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="block p-3 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-orange-500' : 'hover:bg-stone-700' }}">
                Categories
            </a>

            <a href="{{ route('admin.ingredients.index') }}"
               class="block p-3 rounded-lg {{ request()->routeIs('admin.ingredients.*') ? 'bg-orange-500' : 'hover:bg-stone-700' }}">
                Inventory
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="block p-3 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-orange-500' : 'hover:bg-stone-700' }}">
                Orders
            </a>

            <a href="{{ route('admin.staff.index') }}"
               class="block p-3 rounded-lg {{ request()->routeIs('admin.staff.*') ? 'bg-orange-500' : 'hover:bg-stone-700' }}">
                Staff
            </a>

            <a href="{{ route('admin.attendance.index') }}"
                class="block p-3 rounded-lg {{ request()->routeIs('admin.attendance.*') ? 'bg-orange-500' : 'hover:bg-stone-700' }}">
                    Attendance
            </a>

        </nav>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf

            <button type="submit"
                    class="text-red-300 hover:text-red-100 p-3">
                Logout
            </button>
        </form>

    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0">

        <!-- Top Header -->
        <header class="bg-white px-6 py-5 shadow-sm flex justify-between items-center">

            <div>
                <h2 class="text-xl font-bold text-stone-800">
                    @yield('title', 'Admin Dashboard')
                </h2>

                <p class="text-sm text-stone-500">
                    Milk Tea & Coffee Administration
                </p>
            </div>

            <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-full text-sm font-semibold">
                Administrator
            </span>

        </header>

        <!-- Page Content -->
        <main class="p-6 md:p-10">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>

